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

trait Documentos {

    // public static function GeneraDocumentoLectura($request,$objLecturaNoProcesada)
    public static function GeneraDocumentoLectura($request) 
    {
        try {
 
            //dd('flat:GeneraDocumentoLectura');
            $date = Carbon::parse($request->fecha)->locale('es');
                    $fecha=$date->format('Y-m-d');
                    $mes_cobro=strtoupper($date->monthName);// mes en idioma español

            $objReadingLast=Reading::where('meter_id',$request->meter_id)
                ->where('estado_lectura','VIGENTE')
                ->where('condicion_lectura','EN PROCESO')
                ->where('validate','VALIDADA')
                ->orderBy('id','desc')
                ->first();

        

            $objLecturaNoProcesada=Reading::create([
                'meter_id'=>$request->meter_id,
                'mes_cobro'=>$mes_cobro,
                'validate'=>'VALIDADA',
                'fecha'=>$fecha,
                'lectura'=>$request->lectura_nueva,
                'average'=>null,
                'estado_lectura'=>'VIGENTE',
                'condicion_lectura'=>'EN PROCESO',            
            ]);
            //  dd($objReadingLast);

            //cambia el estado de la ultima lectura a PROCESADA

            $objReadingLast->condicion_lectura='PROCESADA';        
            $objReadingLast->save();

            

            $objCliente=Customer::find($objLecturaNoProcesada->meter->customer->first()->id);

            $objMedidor=Meter::find($objLecturaNoProcesada->meter->id);

            // Busca el ultimo documento de cobro por lectura del medidor en cuestion.
            $objUltimoDocumentoLectura=Document::where('estado_documento','VIGENTE')
                ->where('condicion_documento','PENDIENTE')
                ->whereNotNull('reading_id')
                ->where('meter_id', $objMedidor->id)
                ->orderBy('id', 'DESC')
                ->first();

                //dd($objUltimoDocumentoLectura);

            $objResumenDocumento=self::Generadocumento($objCliente,$objMedidor,$objLecturaNoProcesada,null,null,$fecha);

            if ($objResumenDocumento->sumaTotal() === 0) {

                $objResumenDocumento->condicion_documento='PAGADO';
                $objResumenDocumento->fecha_pago=date('Y-m-d');
                $objResumenDocumento->save();
            }

           

            // if ($objUltimoDocumentoLectura->count() > 0 && isset($objUltimoDocumentoLectura)) {
            if (isset($objUltimoDocumentoLectura)) {
                 $objUltimoDocumentoLectura->condicion_documento='MOROSO';
                    $objUltimoDocumentoLectura->save();

                // if ($objUltimoDocumentoLectura->count() > 0) {

                //     $objUltimoDocumentoLectura->condicion_documento='MOROSO';
                //     $objUltimoDocumentoLectura->save();
                // }
            }

            return $objResumenDocumento;


        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();
            return redirect()->route('documents.consumption.create', 1);
        }        
	}

	protected static  function GeneraDocumentoServicioMedidor($objMedidor,$arrayServicios,$descuento,$fecha) 
    {

		$objCliente=$objMedidor->customer->first();        
		return self::Generadocumento($objCliente,$objMedidor,null,$arrayServicios,$descuento,$fecha);
	}

	protected static  function GeneraDocumentoServicioCliente($objCliente,$arrayServicios) 
    {
		//...code
	}

	protected static  function Generadocumento($objCliente,$objMedidor=null,$objLecturaNoProcesada=null,$arrayServicios=null,$descuento=null,$fecha=null) 
    {

        try {

            $objResumenDocumento=Document::create([
                'parent_id'=>null,
                'expense_id'=>null,
                'meter_id'=>$objMedidor->id,
                'customer_id'=>$objCliente->id,
                'reading_id'=>(is_null($objLecturaNoProcesada))?null:$objLecturaNoProcesada->id,
                'estado_documento'=>'VIGENTE',
                'condicion_documento'=>'PENDIENTE',
                'agreement_id'=>null,
                'applicationstate_id'=>null,
                'typedocument_id'=>12,
                'user_id'=>null,
                'fecha'=>$fecha,
                'numero_orden'=>null,
                'nota'=>null,
                'fecha_pago'=>null,
                'previoustypedocument_id'=>null,
                'fecha_traspaso'=>null,
		    ]);

            self::detalle($objResumenDocumento,$objLecturaNoProcesada,$arrayServicios,$descuento);

            return $objResumenDocumento;

        }catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();
            return redirect()->route('documents.consumption.create', 1);
        }	
	}

	protected static  function detalle($objResumenDocumento,$objLecturaNoProcesada,$arrayServicios,$descuento) 
    {

        try {
            if (isset($objLecturaNoProcesada)) {

                self::detalleCargoFijo($objResumenDocumento);
                self::detalleTramosConsumo($objResumenDocumento,$objLecturaNoProcesada);
                self::subsidios($objResumenDocumento,$objLecturaNoProcesada);
            }
            if (isset($arrayServicios)) {
                self::detalleServicios($objResumenDocumento,$arrayServicios,$descuento);
            }            
        }catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();

            return redirect()->route('documents.consumption.create',1);
        }		
	}

	protected static  function subsidios($objResumenDocumento,$objLecturaNoProcesada) {

        try {

            $objSubsidio=$objLecturaNoProcesada->meter->benefit()->where('estado_subsidio','VIGENTE')->first();
            
            if (isset($objSubsidio)) {

                $objServicioCargoFijo=Service::where('name','CARGO FIJO')->first();
                $diferencialLecturas= self::metrosConsumidos($objLecturaNoProcesada);

                switch ($objSubsidio->condicion_subsidio) {

                    case 'TOTAL':

                        $objDetailDocument=Detail::create([
                            'document_id'=>$objResumenDocumento->id,
                            'estado_detalle'=>1,
                            'service_id'=>11,
                            'stretche_id'=>null,
                            'cantidad'=>1,
                            'valor'=>$objResumenDocumento->sumaTotal()*-1,
                            'neto'=>$objResumenDocumento->sumaTotal()*-1,
                            'iva'=>0,
                            'total'=>$objResumenDocumento->sumaTotal()*-1,
                            'detalle'=>'SUBSIDIO '.$objSubsidio->tipo_subsidio.' TOTAL POR $ '.  number_format($objResumenDocumento->sumaTotal(),0,',','.'),
                        ]);

                    break;

                    case 'MONTO':

                    
                        if ($diferencialLecturas > 0) {

                            $montoDocumento = $objResumenDocumento->sumaTotal();
                            $montoSubsidio = $objLecturaNoProcesada->meter->benefit->first()->monto;
                            $montoTotal = $montoDocumento -  $montoSubsidio;
                            //dd($montoSubsidio);
                            // dd($objLecturaNoProcesada->meter->benefit->first()->monto);
                            if ($montoDocumento >= $montoSubsidio) {
                        
                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objResumenDocumento->id,
                                    'estado_subsidio'=>1,
                                    'service_id'=>11,
                                    'stretche_id'=>null,
                                    'cantidad'=>1,
                                    'valor'=>$montoSubsidio*-1,
                                    'neto'=>$montoSubsidio*-1,
                                    'iva'=>0,
                                    'total'=>$montoSubsidio*-1,
                                    'detalle'=>'SUBSIDIO INTERNO: POR UN MAXIMO DE $ '.number_format($objLecturaNoProcesada->meter->benefit->first()->monto,0,',','.')
                                ]);

                                    //dd($objDetailDocument);
                            }
                            if ($montoDocumento < $montoSubsidio) {

                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objResumenDocumento->id,
                                    'estado_subsidio'=>1,
                                    'service_id'=>11,
                                    'stretche_id'=>null,
                                    'cantidad'=>1,
                                    'valor'=>$montoDocumento*-1,
                                    'neto'=>$montoDocumento*-1,
                                    'iva'=>0,
                                    'total'=>$montoDocumento*-1,
                                    'detalle'=>'SUBSIDIO INTERNO: POR UN MAXIMO DE $ '.number_format($objLecturaNoProcesada->meter->benefit->first()->monto,0,',','.')
                                ]);
                            }
                    }
                    break;

                }
		    }

        }catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();
            return redirect()->route('documents.consumption.create', 1);
        }       
	}

	protected static  function convenios($objMedidor) {
        // ...code
	}

	protected static  function detalleCargoFijo($objResumenDocumento) 
    {

		$objServicioCargoFijo=Service::where('name','CARGO FIJO')->first();

		return Detail::create([
			'document_id'=>$objResumenDocumento->id,
			'estado_detalle'=>1,
			'service_id'=>1,
			'stretche_id'=>null,
			'cantidad'=>1,
			'valor'=>$objServicioCargoFijo->valor,
			'neto'=>$objServicioCargoFijo->valor,
			'iva'=>0,
			'total'=>$objServicioCargoFijo->valor,
			'detalle'=>$objServicioCargoFijo->name,
		]);
	}

	protected static  function detalleServicios($objResumenDocumento,$arrayServicios,$descuento) {
		// dd($arrayServicios);
		foreach ($arrayServicios as $key => $value){

			$objService=Service::find($value);

			Detail::create([
				'document_id'=>$objResumenDocumento->id,
				'estado_detalle'=>1,
				'service_id'=>$objService->id,
				'stretche_id'=>null,
				'cantidad'=>1,
				'valor'=> $objService->valor,
				'neto'=>$objService->valor*1,
				'iva'=>null,
				'total'=>null,
				'detalle'=>$objService->name,
			]);
		}

	}

	protected static  function detalleTramosConsumo($objResumenDocumento,$objLecturaNoProcesada) {

        try {

            $metrosConsumidos=self::metrosConsumidos($objLecturaNoProcesada);

            if($metrosConsumidos > 0){
                $arrayTramos=self::tramos($metrosConsumidos);
                foreach ($arrayTramos as $key=>$metrosTramo) {
                    Detail::create([
                        'document_id'=>$objResumenDocumento->id,
                        'estado_detalle'=>1,
                        'service_id'=>12,
                        'stretche_id'=>Stretche::where('id',$key+2)->select('id')->get()[0]->id,
                        'cantidad'=>$metrosTramo,
                        'valor'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor,
                        'neto'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                        'iva'=>0,
                        'total'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                        'detalle'=>Stretche::where('id',$key+2)->select('name')->get()[0]->name,
                    ]);
                } // endForeach
            }            
        }catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();
            return redirect()->route('documents.consumption.create', 1);
        }        
	}

	protected static  function tramos($metrosConsumidos) 
    {

        try {

            $netoTramo=array();
            $metrosTramo=array();
            $stretches=Stretche::all();

            foreach($stretches as $key=>$stretche) {
                if ($metrosConsumidos > $stretches[$key+1]->termino){
                    $netoTramo[$key]=($stretches[$key+1]->termino-$stretches[$key]->termino)*$stretches[$key+1]->valor;
                    $metrosTramo[$key]=($stretches[$key+1]->termino-$stretches[$key]->termino);
                }
                else{
                    $netoTramo[$key]=($metrosConsumidos -$stretches[$key]->termino)*$stretches[$key+1]->valor;
                    $metrosTramo[$key]=($metrosConsumidos -$stretches[$key]->termino);
                    break;
                }
            }

            return $metrosTramo;

        }catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('Trait: documentos - ' . $e->getMessage())->error();
            return redirect()->route('documents.consumption.create', 1);
        }        
    }

	protected static  function metrosConsumidos($objLecturaNoProcesada) 
    {

		return $objLecturaNoProcesada->meter->diferencialLecturas();
	}
}
