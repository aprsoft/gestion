<?php

namespace App\Http\Controllers;


use App\Models\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Clases\_DetailDocument;
use App\Models\Document;
use App\Models\Detail;
use App\Models\Reading;
use App\Models\Meter;
use App\Models\Service;
use App\Models\CustomerMeter;
use Illuminate\Support\Facades\DB;
use App\Traits\TransaccionesDte;
use App\Traits\Documentos;
use App\Models\Typedocument;
// use Illuminate\Support\Carbon;
use App\Mail\DocumentMail as documentEmail;
use App\Mail\PaymentMail as paymentEmail;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Contracts\Database\Eloquent\Builder;
use App\Http\Controllers\PaymentController;
use App\Models\DocumentPayment;
use Carbon\Carbon;
use App\Models\ResponseDte;


class DocumentController extends Controller
{
    use TransaccionesDte,documentos;

    public function index(Request $request,$año) {
        $año_base=Carbon::now();
        $año_base->subYear(3);
        $año_base->format('Y');
        $years = range(Carbon::now()->year,$año_base->format('Y'));

        if ($request->ajax()) {

            $inicio=$año.'-01-01';
            $termino=$año.'-12-31';

            $documents=Document::where('estado_documento','VIGENTE')->whereBetween('fecha', [$inicio, $termino])->get();
            

            return Self::indexDocuments($request,$documents);
        }
        return view('documents/index',compact('año','years'));
    }

    public function show(Request $request,Document $document) {

        $details=$document->details;
        $documentoReferencia=Document::find($document->parent_id);

            if ($request->ajax()){
                return DataTables()->of($details)

            ->editColumn('cantidad', function($details){
                return $details->cantidad;
            })
            ->editColumn('valor', function($details){
                return  $details->valor;
            })
            ->editColumn('detalle', function($details){
                return  $details->detalle;
            })
            ->editColumn('neto', function($details){

                return  $details->neto;
            })

            ->editColumn('iva', function($details){
                return  $details->iva;
            })
            ->editColumn('total', function($details){
                return  $details->total;
            })

            ->rawColumns(['action'])
            ->toJson();
            }

        return view('documents.show',compact('document','documentoReferencia'));
    }

    public function indexDocumentsCustomer(Request $request,Customer $customer) {

            //dd('flat:indexDocumentsPaymentCustomer');

            $documents=$customer->documents;

            if ($request->ajax()){
                return Self::indexDocuments($request,$documents);
            }
            return view('documents.customer.index',compact('customer'));
    }

    public function indexDocumentsContract(Request $request,CustomerMeter $customerMeter) {

        $documents=$customerMeter->meter->documents()
            ->where('customer_id',$customerMeter->customer_id)
            ->where('meter_id',$customerMeter->meter_id)
            ->where('estado_documento',1)
            ->get();

            if ($request->ajax()){
                return Self::indexDocuments($request,$documents);
            }
            return view('documents.contract.index',compact('customerMeter'));

    }

    public function indexDocumentsMicrometer(Request $request,Meter $meter) {

        $documents=Document::where('meter_id',$meter->id)->get();


        if ($request->ajax()) {
            return Self::indexDocuments($request,$documents);
        }

        return view('documents.meter.micrometer.index',compact('meter'));
    }

    public function indexDocumentsPaymentMicrometer(Request $request,Meter $meter) {

        //dd('flat:indexDocumentsPaymentCustomer');

        $documents=$meter->documents()
        ->where('estado_documento',1)
        ->whereIn('condicion_documento',[2,3])
        ->get();

        if ($request->ajax()) {

            return DataTables()->of($documents)
            // ->editColumn('id',function($documents){
            //     return $documents->id;
            // })
            ->editColumn('fecha_emision', function($documents){
                // return $documents->reading->mes_cobro.' : '.$documents->fecha;
                return (is_null($documents->fecha))?'':$documents->fecha;

            })

            ->editColumn('numero_medidor', function($documents) {
                // dd($documents->meter);
                return  (isset($documents->meter))?$documents->meter->numero_medidor:'';
            })

            ->editColumn('estado', function($documents){
                return  $documents->condicion_documento;
            })
            ->editColumn('detalle', function($documents){

                // return is_null($documents->reading_id)?'SERVICIO':'LECTURA';
                return is_null($documents->reading_id)?'SERVICIO':$documents->reading->mes_cobro;
            })

            ->editColumn('folio', function($documents){
                return  $documents->typedocument->abrev.' : '.$documents->folio;
            })
            ->editColumn('total', function($documents){
                return  $documents->sumaTotal();
            })
            ->addColumn('action',function($documents){

                // $document_id=$documents->id;
                return view('documents.payment.meter.action',compact('documents'));
            })
            ->rawColumns(['action'])
            ->toJson();
            // ->rawColumns(['actions'])
            // ->make(true);
        }

        return view('documents.payment.meter.index',compact('meter'));
    }

    public function indexDocumentsPaymentCustomer(Request $request,Customer $customer) {

        //  dd('flat:indexDocumentsPaymentCustomer');

        $documents=$customer->documents()
        ->where('estado_documento',1)
        ->whereIn('condicion_documento',[2,3])
        ->get();

        if ($request->ajax()) {

            return DataTables()->of($documents)
            // ->editColumn('id',function($documents){
            //     return $documents->id;
            // })
            ->editColumn('fecha_emision', function($documents){
                // return $documents->reading->mes_cobro.' : '.$documents->fecha;
                return (is_null($documents->fecha))?'':$documents->fecha;

            })

            ->editColumn('numero_medidor', function($documents) {
                // dd($documents->meter);
                return  (isset($documents->meter))?$documents->meter->numero_medidor:'';
            })

            ->editColumn('estado', function($documents){
                return  $documents->condicion_documento;
            })
            ->editColumn('detalle', function($documents){

                // return is_null($documents->reading_id)?'SERVICIO':'LECTURA';
                return is_null($documents->reading_id)?'SERVICIO':$documents->reading->mes_cobro;
            })

            ->editColumn('folio', function($documents){
                return  $documents->typedocument->abrev.' : '.$documents->folio;
            })
            ->editColumn('total', function($documents){
                return  $documents->sumaTotal();
            })
            ->addColumn('action',function($documents){

                // $document_id=$documents->id;
                return view('documents.payment.customer.action',compact('documents'));
            })
            ->rawColumns(['action'])
            ->toJson();
            // ->rawColumns(['actions'])
            // ->make(true);
        }

        // if ($request->ajax()){
        //     return Self::indexDocuments($request,$documents);
        // }
        return view('documents.payment.customer.index',compact('customer'));
    }

    public function createDocumentConsumption(Request $request) {

        $meters = Meter::Activos();

        if($meters->count()<1) {
            flash('No existen medidores activos en el sistema de gestion');
            return redirect()->route('inicio');
        }

        if ($request->ajax()){
            $meters = Meter::Activos();

            return response()->json($meters);
        }

        return view('/documents/readings/create');
	}

    public function createDocumentService(Customer $customer) {

        $services=Service::where('tipo_servicio',2)->where('estado_servicio','VIGENTE')->get();
        $typedocuments=Typedocument::all();

        return view('documents.customer.create',compact('services','typedocuments','customer'));
    }

    public function storeDocumentConsumption(Request $request) {

         if($request->ajax()) {
            DB::beginTransaction();
            try {
                //dd('flat:storeDocumentConsumption');
                //dd([[['razonSocialEmisor'=>'razon no corresponde'],['Keytest12'=>'valuestest12']]]);

                $objDocument=Documentos::generaDocumentoLectura($request);
                //dd($objDocument);
                $respuestaApi=TransaccionesDte::envioDatosApi($objDocument);
                //dd($respuestaApi);                
                //DB::commit();

                if (isset($respuestaApi["TIMBRE"]) || isset($respuestaApi["WARNING"])) {

                    $respuesta=TransaccionesDte::ingresoExitoRespuestaApi($respuestaApi,$objDocument);
                    DB::commit();

                }else {

                    DB::rollBack();
                    $respuesta=TransaccionesDte::ingresoErrorRespuestaApi($respuestaApi,$objDocument);

                }

                if (($respuesta['estado']) && isset($objDocument->meter->email_medidor)) {
                     // CON CORREO

                    // Mail::to($objDocument->meter->email_medidor)->send(new documentEmail($objDocument));

                    return response()->json(['mensaje'=>$respuesta['descripcion'],'objLectura'=>$objDocument->meter->objUltimaLectura()]);

                }
                if (($respuesta['estado']) && !isset($objDocument->meter->email_medidor)) {
                    // SIN CORREO
                    return response()->json(['mensaje'=>$respuesta['descripcion'],'objLectura'=>$objDocument->meter->objUltimaLectura()]);
                }
                if (!$respuesta['estado']){
                    // ERRORES 

                    return response()->json(['mensaje'=>$respuesta['descripcion'],'objLectura'=>$objDocument->meter->objUltimaLectura()]);
                }
            }
            catch(\Exception $e) {
                DB::rollback();
                flash('Error: store (rollback)'.$e->getMessage())->error();
                return false;
            }

        }
    }

    public function storeDocumentService(Request $request) {


            DB::beginTransaction();
            try {


                $objMedidor=Meter::find($request->meter_id);
                $arrayServicios=$request->service_id;
                $descuento=null;
                $fecha=date('Y-m-d');

                $objDocument=Documentos::GeneraDocumentoServicioMedidor($objMedidor, $arrayServicios,$descuento,$fecha);

                $respuestaApi=TransaccionesDte::envioDatosApi($objDocument);

                if (isset($respuestaApi["TIMBRE"]) || isset($respuestaApi["WARNING"])) {

                    $respuesta=TransaccionesDte::ingresoExitoRespuestaApi($respuestaApi,$objDocument);
                    DB::commit();

                }else {
                    DB::rollBack();
                    $respuesta=TransaccionesDte::ingresoErrorRespuestaApi($respuestaApi,$objDocument);
                    flash('No se pudo generar el documento para '.$objMedidor->customer->first()->fullName);
                    flash($respuestaApi['error']['message']);

                    return redirect()->route('documents.customer.create',$objMedidor->customer->first()->id);

                }

                if (($respuesta['estado']) && isset($objDocument->meter->email_medidor)) {
                     // CON CORREO

                    //Mail::to($objDocument->meter->email_medidor)->send(new documentEmail($objDocument));
                    flash('Se generaro exitosamente el documento para '.$objMedidor->customer->first()->fullName);


                    return redirect()->route('documents.payment.customer.index',$objMedidor->customer->first()->id);
                    // return response()->json(['mensaje'=>$respuesta['descripcion'],'objLectura'=>$objDocument->meter->objUltimaLectura()]);

                }
                if (($respuesta['estado']) && !isset($objDocument->meter->email_medidor)) {
                    // SIN CORREO

                    flash('Se generaro exitosamente el documento para '.$objMedidor->customer->first()->fullName);
                    return redirect()->route('documents.payment.customer.index',$objMedidor->customer->first()->id);

                    // return response()->json(['mensaje'=>$respuesta['descripcion'],'objLectura'=>$objDocument->meter->objUltimaLectura()]);
                }

            }
            catch(\Exception $e) {
                DB::rollback();
                flash('Error: storeService (rollback)');
                return false;
            }


    }

    public function notaCredito(Document $document,$codigo_referencia=1) {

        DB::beginTransaction();

        try{
            //  $objDocument->documentstatu_id=7;
             $document->update(['condicion_documento'=>'ANULADO']);
            // $document->condicion_documento='ANULADO';
            // $document->save();
            
             //dd($document);

            $payment=$document->payment->first();
            // dd($payment);

            // if ($payment->count() > 0) {
            if (isset($payment)) {
                $anularPago = new PaymentController;
                $anularPago->delete($payment);
            }

            if (isset($document->reading)) {

                $document->reading->meter->objPenultimaLectura()->update(['condicion_lectura'=>'EN PROCESO']);

                $document->reading->update(['estado_lectura'=>'NO VIGENTE','condicion_lectura'=>'EN PROCESO']);

            }

            $objNotaCredito=Document::create([
                'parent_id'=>$document->id,
                'CodRef'=>$codigo_referencia,
                'expense_id'=>null,
                'meter_id'=>$document->meter_id,
                'customer_id'=>$document->customer_id,
                'reading_id'=>null,
                //  'documentstate_id'=>1,
                //  'documentstatu_id'=>9,
                'estado_documento'=>'VIGENTE',
                'condicion_documento'=>'APLICADA',
                //  'caf_id'=>1000,
                'agreement_id'=>null,
                'applicationstate_id'=>1,
                'typedocument_id'=>13,
                //  'typefolio_id'=>6,
                'user_id'=>null,
                'folio'=>null,
                'fecha'=>date('Y-m-d'),
                'numero_orden'=>null,
                'nota'=>null,
                'fecha_pago'=>null,
                'previoustypedocument_id'=>null,
                'fecha_traspaso'=>null,
                'centro_costo'=>null,
            ]);

            foreach($document->details as  $detalle) {

                $objDetail=Detail::create([
                    'document_id'=>$objNotaCredito->id,
                    'estado_detalle'=>'VIGENTE',
                    'service_id'=>$detalle->service_id,
                    'stretche_id'=>$detalle->stretche_id,
                    'cantidad'=>$detalle->cantidad,
                    'valor'=> $detalle->valor,
                    'neto'=>$detalle->neto,
                    'iva'=>0,
                    'total'=>$detalle->neto,
                    'detalle'=>$detalle->detalle
                ]);
            }


            $respuestaApi=TransaccionesDte::envioDatosApi($objNotaCredito);
            //dd($respuestaApi);
            if (isset($respuestaApi["TIMBRE"]) || isset($respuestaApi["WARNING"])) {
                $respuesta=TransaccionesDte::ingresoExitoRespuestaApi($respuestaApi,$objNotaCredito);
                DB::commit();

                flash($respuesta['descripcion']);
                return redirect()->route('documents.show',$objNotaCredito->id);

            }else {
                DB::rollBack();
                $respuesta=TransaccionesDte::ingresoErrorRespuestaApi($respuestaApi,$objNotaCredito);

                flash($respuesta['descripcion']);
                return redirect()->route('documents.customer.index',$objNotaCredito->customer_id);

            }


            Return redirect()->route('documents.show',$objNotaCredito->id);
        }
        // catch(\Exception $e) {
        // DB::rollback();
        // flash('No se pudo generar el documento, contacte al administrador del sistema')->important()->error();
        // return redirect()->route('inicio');
        // }
        catch(\Exception $e) {
                DB::rollback();
                flash('No se pudo generar la Nota de Credito, contacte al administrador del sistema'. $e->getMessage())->error();
                return false;
            }

    }

    public function unpaidDocumentContract($meter_id) {

        $contract=CustomerMeter::where('meter_id',$meter_id)
            ->where('estado_contrato',1)
            ->first();

            $documents=Document::join('meters','meters.id','documents.meter_id')
            ->join('customer_meter','customer_meter.meter_id','meters.id')
            ->where('documents.customer_id',$contract->customer_id)
            ->where('documents.meter_id',$contract->meter_id)
            ->where('estado_documento','VIGENTE')
            ->where('customer_meter.id',$contract->id)
            ->whereIn('condicion_documento',['PENDIENTE','MOROSO'])
            ->get();

            return response()->json(['mensaje'=>($documents->count()>0)?true:false]);



    }



    private static function indexDocuments(Request $request,$documents) {

        return DataTables()->of($documents)
        // return DataTables::of($documents)

            ->editColumn('id',function($documents) {
                return (string)$documents->id;
            })
            ->editColumn('cliente',function($documents) {
                return $documents->customer->fullName;
            })
            ->editColumn('numero_medidor', function($documents) {
                return (string)$documents->meter->numero_medidor;
            })
            ->editColumn('fecha_emision', function($documents) {
                // return (is_null($documents->reading))? $documents->fecha:$documents->reading->mes_cobro.' : '.$documents->fecha;
                return (isset($documents->fecha))?$documents->fecha:'';
            })
            ->editColumn('estado', function($documents) {
                return  $documents->condicion_documento;
            })
            ->editColumn('detalle', function($documents) {
                 return isset($documents->reading)?'CONSUMO :'.$documents->reading->mes_cobro:'SERVICIO';
            })
            ->editColumn('folio', function($documents) {
                return  $documents->typedocument->abrev.' : '.(string)$documents->folio;
            })
            ->editColumn('comprobante', function($documents) {

                $payment=Document::find($documents->id)->payment->first();

                return is_null($payment)?'':(string)$payment->id;
            })
            ->editColumn('total', function($documents) {
                return  $documents->sumaTotal();
            })
            ->addColumn('action',function($documents) {
                $document_id=$documents->id;
                return view('documents.action',compact('document_id'));
            })
            ->rawColumns(['action'])
            ->toJson();
            // ->rawColumns(['actions'])
            // ->make(true);

    }



    // public  function storeDteProveedores($tipo_documento=null) {

    //     $pagina=0;
    //     $formato='json';

    //     $objDocumento=Document::whereNotNull('documents.expense_id')
    //         ->select('documents.fecha')
    //         ->orderBy('fecha','desc')
    //         ->first();

    //     (!isset($objDocumento))?$fecha='2017-01-01':$fecha=$objDocumento->fecha;


    //     DB::beginTransaction();

    //     try {
    //         $ciclo_nuevo_ingreso=0;
    //         do {
    //                 $pagina++;
    //                 $documentos=TransaccionesDte::listadoDocumentosProveedoresApi($pagina,$fecha);

    //                 return (!isset($documentos))?'No hay documentos para ingresar':null;


    //                 // Recorre los documentos e ingresa los datos
    //                     foreach($documentos->data as $indice => $valor) {
    //                         //sleep(5);
    //                         $rut=$valor->RUTEmisor.'-'.$valor->DV;
    //                         // POST: Recupera los datos del documento

    //                             // $datos_documento=detalleDocumentoProveedorApi($rut,$valor->TipoDTE,$valor->Folio,$formato);
    //                         $datos_documento=TransaccionesDte::detalleDocumentoProveedorApi($rut,$valor->TipoDTE,$valor->Folio,$formato);
    //                              // dd($datos_documento);

    //                         // Validacion: Si el detalle del documento presenta error, siga con el siguiente
    //                             // (!isset($datos_documento))?continue:null;


    //                         // Validacion: Si, status_code, entonces error en API KEY o Rate limit is exceeded
    //                             if (isset($datos_documento->statusCode)) {
    //                                 $objResponseDte=ResponseDte::create([
    //                                     'status_code'=>$datos_documento->statusCode,
    //                                     'error_message'=>$datos_documento->message
    //                                 ]);
    //                                 return  'Error'.$datos_documento->message;
    //                             }

    //                         // Validacion: Si el documento no presenta problemas, ingresar datos.
    //                             if (isset($datos_documento)) {

    //                                 // Consulta: si el proveedor no existe, retorna NULL.

    //                                 $objExpense=Expense::where('expenses.rut',$datos_documento->json->Encabezado->Emisor->RUTEmisor)->first();

    //                                     // dd($objExpense);

    //                                 // Consulta: si el documento no esta ingresado,retorna NULL.
    //                                     $documento=Document::join('expenses','expenses.id','documents.expense_id')->where('documents.folio',$datos_documento->folio)->where('expenses.rut',$datos_documento->json->Encabezado->Emisor->RUTEmisor)->first();

    //                                     // Validacion: Si el proveedor no existe,entonces INGRESAR.
    //                                         if (is_null($objExpense)) {
    //                                             $objExpense=self::ingresoProveedorApi($datos_documento);
    //                                         }

    //                                 // validacion: Si el $documento es NULL, entonces ingresar

    //                                     if (!(isset($documento))) {

    //                                         if (!isset($datos_documento->json->Encabezado->Totales->MntTotal)) {
    //                                             $objResponseDte=ResponseDte::create([
    //                                                 'rut_emisor'=>$datos_documento->json->Encabezado->Emisor->RUTEmisor,
    //                                                 'folio_emisor'=>$datos_documento->folio,
    //                                                 'error_message'=>'Montos no definidos'
    //                                             ]);
    //                                             continue;
    //                                         }

    //                                         $ciclo_nuevo_ingreso++;
    //                                         //dd( $ciclo_nuevo_ingreso);
    //                                         self::ingresoDocumentoProveedorApi($datos_documento,$objExpense);
    //                                     }

    //                             }
    //                     }

    //         } while ($pagina < $documentos->last_page);
    //         //dd($indice);
    //          DB::commit();

    //          return ($ciclo_nuevo_ingreso > 0)?'Ingreso de DTE de proveedores realizado con exito':'No existen nuevos DTE de proveedores';

    //     }
    //     catch(\Exception $e) {
    //         DB::rollback();
    //         flash('No se pudo ingresar los documentos de los proveedores, contacte al administrador del sistema')->important()->error();
    //         return redirect()->route('showCustomer',$request->customer_id);
    //     }

    // }














}
