<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PaymentProcessRequest;
use App\Http\Requests\PartialPaymentsRequest;
use App\Models\Document;
use App\Models\Detail;
use App\Models\Customer;
use App\Models\Meter;
use App\Models\Addresse;
use App\Models\Typefolio;
use App\Models\Payment;
use App\Models\CustomerMeter;
use App\Mail\PaymentMail as paymentEmail;
use Illuminate\Support\Facades\Mail;
use DB;

class PaymentProcessController extends Controller {

	public function index() 
	{

		return view('payments/index');
	}

	public function show(Payment $payment) 
	{



		return view('payments/show',compact('payment'));
	}


	public function createFull($option,$id) {


	
		if ($option == 1){


			$customer=Customer::find($id);
			// dd($customer->documentos_impagos);
			//dd($customer->documentosImpagos());
			$type= 'Cliente';

			if($customer->documentos_impagos()->count()==0) {

				flash('El cliente no tiene documentos impagos')->important();
				return redirect()->route('payments');


			}
			else {	

				
				$customer=Customer::find($id);
				$arrayObjDocuments=$customer->documentos_impagos;	
							
				$typefolios=Typefolio::all();

				return view('payments/create',compact('arrayObjDocuments','customer','type','typefolios'));
			}

		}
		elseif ($option == 2) {	
		
			//dd('medidor');
			$type= 'Medidor';
			$meter=Meter::find($id);			

			if ($meter->documentos_impagos()->count()==0) {				

					flash('El medidor no tiene documentos impagos')->important();
					return redirect()->route('payments');
				}
			else {
					
				//dd(9);
					$arrayObjDocuments=$meter->documentos_impagos;
				
					//dd($arrayObjDocuments);
					// $customer=$meter->customers()->where('customermeterstate_id',1)->first();	
					$typefolios=Typefolio::all();


					return view('payments/create',compact('arrayObjDocuments','meter','type','typefolios'));
			}	

				


		}			
				
	} //end public function create


	public function createPartial($option,$id) {

		$customer=Customer::find($id);

		dd($customer);		

		if ($option == 1){	

			$type= 'Cliente';

			if(unpaidDocumentsExistCustomer($id)[0]->count==0) {

				flash('El cliente no tiene documentos impagos')->important();
				return redirect()->route('payments');
			}
			else {			
			
				$arrayObjDocuments=unpaidDocumentsCustomer($id);					
				$typefolios=Typefolio::all();
				return view('partialpayments/create',compact('arrayObjDocuments','type','typefolios'));
			}
		}
		elseif ($option == 2){
		
			$meter=Meter::find($id);
			$type= 'Medidor';		

			if(unpaidDocumentsExistMeter($id)[0]->count==0) {
					dd($arrayObjDocuments);

				flash('El medidor no tiene documentos impagos')->important();
				return redirect()->route('payments');
			}
			else {			
				
				$arrayObjDocuments=unpaidDocumentsMeter($id);										
				$typefolios=Typefolio::all();
				return view('partialpayments/create',compact('arrayObjDocuments','type','typefolios'));
			}			
		}		
	} //end public function create


    
	public function StoreFull(PaymentProcessRequest $request) {

		// dd($request);
		 $descuento=(int)str_replace('.','',str_replace('$','',$request->descuento));

		DB::beginTransaction();
		try	{

			$paymentAmount=array();				
			$saldo_documento = array();	

			foreach ($request->document_id as $document_id) {	

				$objDocument=Document::find($document_id);
				$arrayObjbillingDataByMeter = $objDocument->meter->addresses()->where('state','vigente')->first();				
				$typefolio_id=$arrayObjbillingDataByMeter->typefolio_id;				
				$saldo=$objDocument->sumaTotal()-$objDocument->abonos();
				array_push($saldo_documento,$saldo);				
				$objDocument->documentstatu_id=1;	
				$objDocument->fecha_pago=date('Y-m-d');				
				$objDocument->save();
			} // end foreach	
			
			$monto_total=array_sum($saldo_documento);
			// $descuento=is_null($request->descuento)? 0:(int)$request->descuento;

			$objPayment=Payment::create([
				'typedocumentpayment_id'=>1,
				'customer_id'=>$request->customer_id,
				'paymentstate_id'=>1,
				'waytopay_id'=>$request->waytopay_id,
				//'user_id'=>
				'numero_comprobante'=>$request->numero_comprobante,
				'detalle'=>$request->detalle,
				'descuento'=>$descuento,
				'monto'=>$monto_total,				
				'fecha'=>$request->fecha,								
			]);	
			//dd($objPayment);			  

			foreach($request->document_id as $key => $document_id) { 

				$objDocument= Document::find($document_id);							
				$objDocument->payments()->attach($objPayment,['documentpaymentstate_id' =>1,'abono'=>$objDocument->saldo()]);				
			} //end Foreach 		

			DB::commit();
		
			flash('El pago fue cancelado correctamente')->important();	

		
			if (!is_null($objDocument->meter->addresses[0]->email)) {
			Mail::to($objPayment->documents[0]->meter->addresses[0]->email)->send(new paymentEmail($objPayment));
			}		
			/*return redirect()->route('payments');*/
			/*return redirect()->route('showCustomer',$request->customer_id);*/

			 return redirect()->route('showPrintPayment',$objPayment->id);

			//return redirect()->route('showPayment',$maxIdPayment);

		} // end Try
		catch(Exception $e) {
			
				DB::rollback();
				flash('Error: Contactarce con el administrador')->important()->error();	
				return redirect()->route('payments');
		} //end Catch	
	} // end public function Store

	public function storePartial(PartialPaymentsRequest $request) {

		DB::beginTransaction(); 
		try {  

 			// dd(array_sum($request->abonoNuevo));

        	$_objPayment=new _Payment();
        	$objPayment=(object)[
				'typedocumentpayment_id'=>1,
				'customer_id'=>$request->customer_id[0],
				'paymentstate_id'=>1,
				'waytopay_id'=>$request->waytopay_id,
				// 'user_id'=>
				'numero_comprobante'=>3,
				'monto'=>array_sum($request->abonoNuevo),	
				'fecha'=>$request->fecha,								
			];	

			//dd($objPayment);
			$_objPayment->create($objPayment);
			$payment_id=$_objPayment->payment_id; 

            foreach ($request->document_id  as $key => $document_id) { 

                if ($request->abonoNuevo[$key] > 0) { 

                	$documents= Document::find($document_id);
						if ($documents->sumaTotal()-$documents->abonos() == $request->abonoNuevo[$key] ) {
												
							$documents->documentstate_id = 1;
							$documents->documentstatu_id = 1;
												; 
							$maxIdPayment=Payment::max('id');                                            
							$Payments= Payment::find($maxIdPayment);

							if(is_null($request->expense_id[$key]))
							{
								$documents->payments()->attach($Payments, ['documentpaymentstate_id' => 1,'abono' => $request->abonoNuevo[$key]]);
								$documents->save();
							}else{
								$documents->payments()->attach($Payments, ['documentpaymentstate_id' => 1,'abono' => $request->abonoNuevo[$key]]);
								$documents->save();
							}						
							// return true;
						}
						else {                 
							// $documents->saldos= $documents->sumaTotal()-$documents->abonos()- $request->abonoNuevo[$key];
							// $documents->abonos=$request->abonoNuevo[$key]; 
							$documents->documentstatu_id = 5;
							$documents->documentstate_id = 1; 
												
							$maxIdPayment=Payment::max('id');                      
							$Payments= Payment::find($maxIdPayment);

							if(is_null($request->expense_id[$key]))
							{
								$documents->payments()->attach($Payments, ['documentpaymentstate_id' => 1,'abono' => $request->abonoNuevo[$key]]);
								$documents->save();
							}else{
							
								$documents->payments()->attach($Payments, ['documentpaymentstate_id' => 1,'abono' => $request->abonoNuevo[$key]]);
								$documents->save();
							} 



							// $documents->payments()->attach($Payments, ['documentpaymentstate_id' => 1,'abono' => $request->abonoNuevo[$key],'typedocumentpayment_id'=>2]);
							// $documents->save();
						
							// return true;
						} //if
                } //if             
            } //foreach
            DB::commit();
            flash('El documento ')->important();
             return redirect()->route('payments');
        } //try
        catch(exception $e){
             DB::rollback();
             return false;

        }//catch  
	} 

    public function cancelPayment(Payment $payment) {

        // if( Auth::user()->roles == 'ADMINISTRADOR' ) { 
        DB::beginTransaction();
        try { 

            if (isset($payment)) { 
          
                foreach ($payment->documents as $key => $document) {

                	$objDocument=Document::where('documents.id','>',$document->id)->where('documents.meter_id',$document->meter_id)->orderBy('documents.id','desc')->get();
                	

                	if (isset($objDocument[$key]->id)) {
	                	$document->documentstatu_id=3;
		                $document->save();
                	}
                	else {

	                	$document->documentstatu_id=2;
		                $document->save(); 
                	}
	               
	                $payment->documents()->updateExistingPivot($document->id, ['documentpaymentstate_id' => 2]); 
	                $payment->paymentstate_id=2;
	                $payment->save(); 
                }       
                DB::commit(); 
                flash('El pago realizado con numero de comprobante '.$payment->id.' fue eliminado correctamente')->important();
                return redirect()->route('showCustomer',['customer'=>$payment->customer->id]);                    
            }            
        }    
        catch(Exception $e) {

                DB::rollback();
                flash('No se puede eliminar el pago realizado con numero de comprobante '.$payment->id.', contacte al administrador del sistema')->error()->important();
                return redirect()->route('showCustomer',['customer'=>$payment->customer->id]);  
        }     
    }
} // end Class
