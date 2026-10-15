<?php

namespace App\Traits;

use App\Models\Meter;
use App\Models\Detail;
use App\Models\Reading;
use App\Models\Service;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Stretche;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

trait Documentos
{
    public static function GeneraDocumentoLectura($request)
    {
        return DB::transaction(function () use ($request) {
            try {
                $fecha = Carbon::parse($request->fecha)->format('Y-m-d');
                $mes_cobro = strtoupper(Carbon::parse($request->fecha)->locale('es')->monthName);

                $lastReading = Reading::where('meter_id', $request->meter_id)
                    ->where('estado_lectura', 'VIGENTE')
                    ->where('condicion_lectura', 'EN PROCESO')
                    ->where('validate', 'VALIDADA')
                    ->latest('id')
                    ->first();

                $newReading = Reading::create([
                    'meter_id' => $request->meter_id,
                    'mes_cobro' => $mes_cobro,
                    'validate' => 'VALIDADA',
                    'fecha' => $fecha,
                    'lectura' => $request->lectura_nueva,
                    'estado_lectura' => 'VIGENTE',
                    'condicion_lectura' => 'EN PROCESO',
                ]);

                if ($lastReading) {
                    $lastReading->update(['condicion_lectura' => 'PROCESADA']);
                }

                $meter = $newReading->meter;
                $customer = $meter->customer()->first();

                $previousDoc = Document::where('estado_documento', 'VIGENTE')
                    ->where('condicion_documento', 'PENDIENTE')
                    ->whereNotNull('reading_id')
                    ->where('meter_id', $meter->id)
                    ->latest('id')
                    ->first();

                $doc = self::GeneraDocumento($customer, $meter, $newReading, null, null, $fecha);

                if ($doc->sumaTotal() === 0) {
                    $doc->update([
                        'condicion_documento' => 'PAGADO',
                        'fecha_pago' => now()->format('Y-m-d'),
                    ]);
                }

                if ($previousDoc) {
                    $previousDoc->update(['condicion_documento' => 'MOROSO']);
                }

                return $doc;

            } catch (\Exception $e) {
                Log::error('Error al generar documento de lectura: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }
        });
    }

    public static function GeneraDocumentoServicioMedidor($meter, $services, $discount, $fecha)
    {
        $customer = $meter->customer()->first();
        return self::GeneraDocumento($customer, $meter, null, $services, $discount, $fecha);
    }

    public static function GeneraDocumentoServicioCliente($customer, $services)
    {
        // Método pendiente de implementación
    }

    protected static function GeneraDocumento($customer, $meter = null, $reading = null, $services = null, $discount = null, $fecha = null)
    {
        return DB::transaction(function () use ($customer, $meter, $reading, $services, $discount, $fecha) {
            try {
                $doc = Document::create([
                    'meter_id' => optional($meter)->id,
                    'customer_id' => $customer->id,
                    'reading_id' => optional($reading)->id,
                    'estado_documento' => 'VIGENTE',
                    'condicion_documento' => 'PENDIENTE',
                    'typedocument_id' => 12,
                    'fecha' => $fecha,
                ]);

                self::generarDetalles($doc, $reading, $services, $discount);

                return $doc;
            } catch (\Exception $e) {
                Log::error('Error al generar documento: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }
        });
    }

    protected static function generarDetalles($doc, $reading, $services, $discount)
    {
        if ($reading) {
            self::detalleCargoFijo($doc);
            self::detalleTramosConsumo($doc, $reading);
            self::aplicarSubsidios($doc, $reading);
        }

        if ($services) {
            self::detalleServicios($doc, $services, $discount);
        }
    }

    protected static function detalleCargoFijo($doc)
    {
        $service = Service::where('name', 'CARGO FIJO')->first();

        Detail::create([
            'document_id' => $doc->id,
            'estado_detalle' => 1,
            'service_id' => $service->id,
            'cantidad' => 1,
            'valor' => $service->valor,
            'neto' => $service->valor,
            'iva' => 0,
            'total' => $service->valor,
            'detalle' => $service->name,
        ]);
    }

    protected static function detalleTramosConsumo($doc, $reading)
    {
        $consumo = self::metrosConsumidos($reading);
        if ($consumo <= 0) return;

        $tramos = self::calcularTramos($consumo);
        foreach ($tramos as $index => $cantidad) {
            $stretche = Stretche::find($index + 2);

            Detail::create([
                'document_id' => $doc->id,
                'estado_detalle' => 1,
                'service_id' => 12,
                'stretche_id' => $stretche->id,
                'cantidad' => $cantidad,
                'valor' => $stretche->valor,
                'neto' => $stretche->valor * $cantidad,
                'iva' => 0,
                'total' => $stretche->valor * $cantidad,
                'detalle' => $stretche->name,
            ]);
        }
    }

    protected static function aplicarSubsidios($doc, $reading)
    {
        $subsidio = $reading->meter->benefit()->where('estado_subsidio', 'VIGENTE')->first();
        if (!$subsidio) return;

        $total = $doc->sumaTotal();

        switch ($subsidio->condicion_subsidio) {
            case 'TOTAL':
                self::crearDetalleSubsidio($doc, $total * -1, 'SUBSIDIO TOTAL');
            break;

            // case 'MONTO':
            //     $monto = $subsidio->monto;
            //     $descuento = min($total, $monto);
            //     self::crearDetalleSubsidio($doc, $descuento * -1, "SUBSIDIO POR MONTO: MÁXIMO $monto");
            
            
            case 'MONTO':
                
                $monto = (int) $subsidio->monto;
                $descuento = min($total, $monto);
                $vlrPagar = $total - $descuento;

                self::crearDetalleSubsidio(
                    $doc,
                    $descuento *-1, // positivo
                    "SUBSIDIO INT. POR MONTO:$ {$descuento} | MONTO INT. A PAGAR EN EL PERIODO: $ {$vlrPagar}"
                );
                
            break;
        }
    }

    protected static function crearDetalleSubsidio($doc, $valor, $descripcion)
    {
        Detail::create([
            'document_id' => $doc->id,
            'estado_subsidio' => 1,
            'service_id' => 11,
            'cantidad' => 1,
            'valor' => $valor,
            'neto' => $valor,
            'iva' => 0,
            'total' => $valor,
            'detalle' => $descripcion,
        ]);
    }

    protected static function detalleServicios($doc, $services, $discount)
    {
        foreach ($services as $id) {
            $service = Service::find($id);
            Detail::create([
                'document_id' => $doc->id,
                'estado_detalle' => 1,
                'service_id' => $service->id,
                'cantidad' => 1,
                'valor' => $service->valor,
                'neto' => $service->valor,
                'iva' => 0,
                'total' => $service->valor,
                'detalle' => $service->name,
            ]);
        }
    }

    protected static function calcularTramos($consumo)
    {
        $result = [];
        $stretches = Stretche::orderBy('termino')->get();

        foreach ($stretches as $i => $tramo) {
            $next = $stretches[$i + 1] ?? null;
            if (!$next) break;

            if ($consumo > $next->termino) {
                $result[$i] = $next->termino - $tramo->termino;
            } else {
                $result[$i] = $consumo - $tramo->termino;
                break;
            }
        }

        return $result;
    }

    protected static function metrosConsumidos($reading)
    {
        return $reading->meter->diferencialLecturas();
    }
}
