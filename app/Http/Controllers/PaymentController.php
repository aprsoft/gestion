<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Document;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Mail\PaymentMail as paymentEmail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\PrintController;
use Yajra\DataTables\DataTables;

class PaymentController extends Controller
{
    public function index(Request $request) {

        if ($request->ajax()){

            $payments=Payment::where('estado_pago','VIGENTE');
            return DataTables::eloquent($payments)
            // return DataTables()->of($payments)
                ->editColumn('id', function($payments) {
                    return (string)$payments->id;
                })
                ->editColumn('cliente', function($payments) {
                    return (is_null($payments->customer))?'NO INDENTIFICADO':$payments->customer->fullName;
                })
                ->editColumn('forma_pago', function($payments) {
                    return $payments->forma_pago;
                })
                ->editColumn('fecha', function($payments) {
                    return $payments->fecha;
                })
                ->editColumn('monto', function($payments) {
                    return  $payments->monto;
                })

                ->addColumn('action',function($payments) {
                    $payment_id=$payments->id;
                    return view('payments.action',compact('payment_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('payments.index');
    }

    public function show(Payment $payment) {

		return view('payments.show',compact('payment'));
	}

    // public function Store(PaymentProcessRequest $request) {
    public function Store(Request $request) {

		$descuento=(int)str_replace('.','',str_replace('$','',$request->descuento));

		DB::beginTransaction();
		try{
			$paymentAmount=array();
			$saldo_documento = array();

			foreach ($request->document_id as $document_id){

				$objDocument=Document::find($document_id);
				$saldo=$objDocument->sumaTotal();
				array_push($saldo_documento,$saldo);
				$objDocument->condicion_documento=1;
				$objDocument->fecha_pago=date('Y-m-d');
				$objDocument->save();
			}

			$monto_total=array_sum($saldo_documento);

			$objPayment=Payment::create([
				'typedocumentpayment_id'=>1,
				'customer_id'=>$objDocument->customer->id,
                'nombre_completo'=>$objDocument->customer->fullName,
                'estado_pago'=>1,
				'paymentstate_id'=>1,
				// 'waytopay_id'=>$request->waytopay_id,
                'tipo_movimiento'=>'INGRESO',
                'forma_pago'=>$request->forma_pago,
				//'user_id'=>
				// 'numero_comprobante'=>$request->numero_comprobante,
				'detalle'=>$request->detalle,
				'descuento'=>$descuento,
				'monto'=>$monto_total,
				'fecha'=>$request->fecha,
			]);

			foreach($request->document_id as $document_id) {

				$objDocument= Document::find($document_id);
				$objDocument->payment()->attach($objPayment,['estado_abono'=>1,'abono'=>$objDocument->saldo()]);
			}


			DB::commit();

            if (isset($objDocument->meter->email_medidor)) {
                Mail::to($objDocument->meter->email_medidor)->send(new paymentEmail($objPayment));
            }

			// flash('El pago fue cancelado correctamente')->important();

            // $print= new PrintController();
            // $print->voucherPayment(Payment::find($objPayment->id));


            // return redirect()->route('customers.payment.index');

			return redirect()->route('prints.payment.voucher',$objPayment->id);
            // return redirect()->route('prints.payment.autoPrint', $objPayment->id);
            //return redirect()->route('customers.payment.index');
		}
		catch(\Exception $e) {

				DB::rollback();
				flash('Error: Contactarce con el administrador: Payment')->important()->error();
				return redirect()->route('customers.payment.index');
		}
	}

    public function delete(Payment $payment){

        // if( Auth::user()->roles == 'ADMINISTRADOR' ) {
        DB::beginTransaction();
        try{

            if (isset($payment)){

                $documentos_pagados=$payment->documents;


                foreach ($documentos_pagados as $document){

                    $fecha_plazo_pago=Carbon::parse($document->fecha);
                    $fecha_actual=Carbon::now()->format('Y-m-d');

                    if ( $fecha_plazo_pago <  $fecha_actual){
                        $document->condicion_documento='MOROSO';
                        $document->save();
                    }
                    else{
                        $document->condicion_documento='PENDIENTE';
                        $document->save();
                    }

	                // $documentos_pagados->updateExistingPivot($document->id, ['estado_abono' =>'NO VIGENTE']);
	                // $payment->estado_pago='NO VIGENTE';
	                // $payment->save();
                }

                $payment->documents()->updateExistingPivot($document->id, ['estado_abono' =>'NO VIGENTE']);
                $payment->estado_pago='NO VIGENTE';
                $payment->save();

                DB::commit();
                flash('El pago realizado con numero de comprobante '.$payment->id.' fue ANULADO correctamente')->important();
                return redirect()->route('documents.payment.customer.index',$payment->customer_id);
            }
        }
        catch(\Exception $e) {
            DB::rollback();
            flash('No se puede eliminar el pago realizado con numero de comprobante '.$payment->id.', contacte al administrador del sistema')->error()->important();
            return redirect()->route('payments.index');
        }
    }
}
