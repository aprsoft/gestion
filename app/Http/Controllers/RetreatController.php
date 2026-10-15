<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\Typefolio;
use App\Clases\_DetailDocument;
use App\Models\Payment;
use App\Models\Document;
use App\Models\Detail;
use App\Models\DocumentPayment;
use App\Models\ResponseDte;
use App\Traits\TransaccionesDte;
use DB;

class RetreatController extends Controller {

    use TransaccionesDte;
   
    public function index() {
        $expenses=Expense::all();
         flash(self::ingresoDteProveedores());
        // flash(self::ingresoDteProveedores(61));
        // flash(self::ingresoDteProveedores(38));
        // flash(self::ingresoDteProveedores(39));
        // $typedocuments=Typedocument::all();
        $tributarios=Typefolio::where('codigo','<>',0)->get();
        //dd($expenses->count());
         // flash(self::ingresoDteProveedores(33));
        return view('retreats.index',compact('expenses','tributarios'));
    }

    public function create() {
        $expenses=Expense::all();
        // $typedocuments=Typedocument::all();
        $tributarios=Typefolio::where('codigo','<>',0)->get();
         //dd($expenses->count());
        return view('retreats.create',compact('expenses','tributarios'));
    }

  
    public function store(Request $request) {
        if ($request->ajax()) {
            $validatedData = $request->validate([
                'folio' => 'required|numeric',
                'total' => 'required|numeric',
                'detalle' => 'required' 
            ]);

            DB::beginTransaction();
            try {  
                
                    if (!is_null($request->expense_id)) { 

                        $objDocument=Document::create([
                            'parent_id'=>null,
                            'expense_id'=>$request->expense_id,
                            'meter_id'=>null,  
                            'customer_id'=>null,
                            'reading_id'=>null,                  
                            'documentstate_id'=>1,
                            'documentstatu_id'=>1,
                            'caf_id'=>null, 
                            'agreement_id'=>null,
                            'applicationstate_id'=>null,
                            'typedocument_id'=>11,                     
                            'typefolio_id'=>$request->tipo_documento,
                            'user_id'=>null,
                            'folio'=>$request->folio,
                            'fecha'=>$request->fecha,
                            'numero_orden'=>null,       
                            'nota'=>$request->observaciones,           
                            'fecha_pago'=>null, 
                            'previoustypedocument_id'=>null,
                            'centro_costo'=>$request->centro_costo,
                            'nota'=>$request->observaciones,
                            'fecha_traspaso'=>null, 
                        ]) ;  

                        $objDetail=Detail::create([
                            'document_id'=>$objDocument->id,
                            'detailstate_id'=>1,
                            'service_id'=>$request->service_id,
                            'stretche_id'=>null,            
                            'cantidad'=>1,                          
                            'valor'=> round($request->total/1.19),
                            'neto'=>round($request->total/1.19),
                             'iva'=>round($request->total-$request->total/1.19),
                            'total'=>$request->total,
                            'detalle'=>$request->detalle,                 
                        ]); 

                        $objPayment=Payment::create([
                            'typedocumentpayment_id'=>2,                      
                            'monto'=>$request->total,
                            'fecha'=>$request->fecha,
                            'waytopay_id'=>$request->forma_pago,         
                            // 'numero_comprobante'=>null,
                            'paymentstate_id'=>1,
                            //'user_id'=>Auth::user()->id,
                            'expense_id'=>$request->expense_id,    
                        ]);

                        $objDocument->payments()->attach( $objPayment,['Documentpaymentstate_id'=>1,'abono'=>$request->total]);     
                    } // end IF ...EXPENSE  
                    DB::commit();
                    return response()->json(['message'=>'El egreso fue realizado']);      
            }
            catch(Exception $e) { 
                DB::rollback();
                flash('No se pudo generar el documento, contacte al administrador del sistema')->important()->error();
                return redirect()->route('showCustomer',$request->customer_id);            
            } 
        } 
    }

    public function delete(Document $objDocument) {

       // dd($objDocument);
        $objDocument->documentstate_id=2;
        $objDocument->save();
        return redirect()->route('indexRetreats');
    }

    public static function ingresoDteProveedores($tipo_documento=null) {



        // $objDocument=Document::whereNotNull('documents.expense_id')->select('documents.fecha')->orderBy('fecha','desc')->first()->fecha;
       
    
        $pagina=0;  
        $formato='json';

        $objDocumento=Document::whereNotNull('documents.expense_id')->select('documents.fecha')->orderBy('fecha','desc')->first();

         //dd(!isset($objDocumento));

        if (!isset($objDocumento)) {
            $fecha='2017-01-01';
        }else{

        $fecha=$objDocumento->fecha;
    }

         //$fecha='2021-02-01';

        
       //dd($fecha);


        // dd(TransaccionesDte::test2());



        // $objDocument=Document::whereNotNull('documents.expense_id')
        //     ->where('documents.documentstate_id',1)
        //     ->orderBy('fecha','desc')
        //     ->first();

        // (is_null($objDocument))?$fecha=date('Y-m-d'):$objDocument->fecha; 

       DB::beginTransaction();
      
        try { 
            $ciclo_nuevo_ingreso=0;
            do {
                    $pagina++;               


                    // POST: Recupera los nuevos documentos de proveedores si es que existen.
                    // $documentos=TransaccionesDte::listadoDocumentosProveedoresApi($pagina,$tipo_documento,$fecha);
                    $documentos=TransaccionesDte::listadoDocumentosProveedoresApi($pagina,$fecha);


                        //$documentos=listadoDocumentosProveedoresApi($pagina,$tipo_documento,$fecha);                  
                        //sleep(2);
                     //dd($documentos);

                    // Validacion: si no hay documento para ingresar, finaliza el proceso.
                        if (!isset($documentos)) {
                           
                            return 'No hay documentos para ingresar';
                        } 

                    // Recorre los documentos e ingresa los datos    
                        foreach ($documentos->data as $indice => $valor) {
                            //sleep(5);
                            $rut=$valor->RUTEmisor.'-'.$valor->DV;
                            // POST: Recupera los datos del documento

                                // $datos_documento=detalleDocumentoProveedorApi($rut,$valor->TipoDTE,$valor->Folio,$formato);  
                            $datos_documento=TransaccionesDte::detalleDocumentoProveedorApi($rut,$valor->TipoDTE,$valor->Folio,$formato);  
                                 // dd($datos_documento);

                            // Validacion: Si el detalle del documento presenta error, siga con el siguiente
                                if (!isset($datos_documento)){
                                    continue;
                                }

                            // Validacion: Si, status_code, entonces error en API KEY o Rate limit is exceeded 
                                if (isset($datos_documento->statusCode)){
                                    $objResponseDte=ResponseDte::create([
                                        'status_code'=>$datos_documento->statusCode,
                                        'error_message'=>$datos_documento->message                                
                                    ]);                              
                                    return  'Error'.$datos_documento->message;              
                                }

                            // Validacion: Si el documento no presenta problemas, ingresar datos. 
                                if (isset($datos_documento)) {                        
                        
                                    // Consulta: si el proveedor no existe, retorna NULL.

                                    $objExpense=Expense::where('expenses.rut',$datos_documento->json->Encabezado->Emisor->RUTEmisor)->first();

                                        // dd($objExpense);

                                    // Consulta: si el documento no esta ingresado,retorna NULL.
                                        $documento=Document::join('expenses','expenses.id','documents.expense_id')->where('documents.folio',$datos_documento->folio)->where('expenses.rut',$datos_documento->json->Encabezado->Emisor->RUTEmisor)->first();
                                        //dd($documento);

                                      

                                        

                                    // Validacion: Si el proveedor no existe,entonces INGRESAR.
                                            if (is_null($objExpense)) {
                                                $objExpense=self::ingresoProveedorApi($datos_documento);     
                                            }                                    
                                     
                                    // validacion: Si el $documento es NULL, entonces ingresar
                                           
                                        if (!(isset($documento))) {

                                            if (!isset($datos_documento->json->Encabezado->Totales->MntTotal)) {
                                                $objResponseDte=ResponseDte::create([
                                                    'rut_emisor'=>$datos_documento->json->Encabezado->Emisor->RUTEmisor,
                                                    'folio_emisor'=>$datos_documento->folio,
                                                    'error_message'=>'Montos no definidos'                 
                                                ]);
                                                continue;
                                            }
                                        
                                            $ciclo_nuevo_ingreso++;
                                            //dd( $ciclo_nuevo_ingreso);
                                            self::ingresoDocumentoProveedorApi($datos_documento,$objExpense); 
                                        } 
                                                                       
                                }                               
                        }  
                      
            } while ($pagina < $documentos->last_page);
            //dd($indice);
             DB::commit();
             if ($ciclo_nuevo_ingreso > 0) {
                return 'Ingreso de DTE de proveedores realizado con exito';

             }
             else{
                return 'No existen nuevos DTE de proveedores';

             }
            
        }
        catch(Exception $e) { 
            DB::rollback();
            flash('No se pudo ingresar los documentos de los proveedores, contacte al administrador del sistema')->important()->error();
            return redirect()->route('showCustomer',$request->customer_id);            
        }    

    } 

    public static function ingresoProveedorApi($objDatosApi) { 



        $objExpense=Expense::create([
            'rut'=>$objDatosApi->json->Encabezado->Emisor->RUTEmisor,
            'giro'=>$objDatosApi->json->Encabezado->Emisor->GiroEmis,          
            'nombres'=>$objDatosApi->json->Encabezado->Emisor->RznSoc,
            'acteco'=>isset($objDatosApi->json->Encabezado->Emisor->Acteco[0])? $objDatosApi->json->Encabezado->Emisor->Acteco[0]: null, 
            'apellido_paterno'=>null, 
            'apellido_materno'=>null, 
            'direccion'=>$objDatosApi->json->Encabezado->Emisor->DirOrigen,
            'telefono_fijo'=>isset($objDatosApi->json->Encabezado->Emisor->Telefono)? $objDatosApi->json->Encabezado->Emisor->Telefono: null,
            // 'telefono_fijo'=>null,  
            'telefono_movil'=>null,         
            'email'=>isset($objDatosApi->json->Encabezado->Emisor->correoEmisor)? $objDatosApi->json->Encabezado->Emisor->correoEmisor: null,
            'comuna'=>$objDatosApi->json->Encabezado->Emisor->CmnaOrigen
        ]);      
        return $objExpense; 
    }

    public static function ingresoDocumentoProveedorApi($objDatosApi,$objExpense) {

     
            // $montoTotal=$objDatosApi->json->Encabezado->Totales->MntTotal;
            // $montoIva=$objDatosApi->json->Encabezado->Totales->IVA;
            // $montoExento=isset($objDatosApi->json->Encabezado->Totales->MntExe)? $objDatosApi->json->Encabezado->Totales->MntExe: 0;
            // $montoNeto=$objDatosApi->json->Encabezado->Totales->MntNeto;
            // $fechaEmision=$objDatosApi->json->Encabezado->IdDoc->FchEmis;
        // $montoIva=$objDatosApi->json->Encabezado->Totales->MntTotal;

        // Ingreso resumen del documento
            $objDocument=Document::create([ 
                'parent_id'=>null,
                'expense_id'=>$objExpense->id,
                'meter_id'=>null,  
                'customer_id'=>null,
                'reading_id'=>null,                  
                'documentstate_id'=>1,
                'documentstatu_id'=>1,
                'caf_id'=>1000,
                'agreement_id'=>null,
                'applicationstate_id'=>null,
                'typedocument_id'=>11,                  
                'typefolio_id'=>Typefolio::where('typefolios.codigo',$objDatosApi->json->Encabezado->IdDoc->TipoDTE)->first()->id,
                'user_id'=>null,
                'folio'=>$objDatosApi->folio,
                'fecha'=>$objDatosApi->json->Encabezado->IdDoc->FchEmis,
                // 'exento'=>$objDatosApi->json->Encabezado->Totales->MntExe,
                'exento'=>isset($objDatosApi->json->Encabezado->Totales->MntExe)? $objDatosApi->json->Encabezado->Totales->MntExe: null,
                'neto'=>isset($objDatosApi->json->Encabezado->Totales->MntNeto)? $objDatosApi->json->Encabezado->Totales->MntNeto:null,
                'iva'=>isset($objDatosApi->json->Encabezado->Totales->IVA)? $objDatosApi->json->Encabezado->Totales->IVA:null,
                'total'=>isset($objDatosApi->json->Encabezado->Totales->MntTotal)? $objDatosApi->json->Encabezado->Totales->MntTotal:null,
                'valor_pagar'=>isset($objDatosApi->json->Encabezado->Totales->VlrPagar)? $objDatosApi->json->Encabezado->Totales->VlrPagar:null,
                'monto_periodo'=>isset($objDatosApi->json->Encabezado->Totales->MontoPeriodo)? $objDatosApi->json->Encabezado->Totales->MontoPeriodo:null,                                         
                'nota'=>null,           
                'fecha_pago'=>null, 
                'previoustypedocument_id'=>null,
                'fecha_traspaso'=>null,
                'centro_costo'=>1,  
            ]); 

            //dd($objDatosApi->json->Encabezado->Totales->MntTotal);

        // Ingreso detalle del documento
            if (isset($objDatosApi->json->Detalle)){
                

                foreach ($objDatosApi->json->Detalle as $objDatos) {

                    // dd($objDatos->QtyItem);

                                   
                    $objDetail=Detail::create([
                        'document_id'=>$objDocument->id,
                        'nroLinDet'=>$objDatos->NroLinDet,
                        'detailstate_id'=>1,
                        'service_id'=>null,
                        'stretche_id'=>null,            
                        'cantidad'=>(!isset($objDatos->QtyItem))?1:$objDatos->QtyItem,                          
                        'valor'=>(!isset($objDatos->PrcItem))?1:$objDatos->PrcItem, 
                        'neto'=>$objDatos->MontoItem,
                        'iva'=>null,
                        'total'=>$objDatos->MontoItem,
                        // 'user_id'=>Auth::user()->id,
                        'detalle'=>$objDatos->NmbItem ,                 
                    ]); 
                }
            }

            if (isset($objDatosApi->json->DscRcgGlobal)){
                

                foreach ($objDatosApi->json->DscRcgGlobal as $objDatosDescuento) {

                    // dd($objDatosDescuento->QtyItem);
                    if ($objDatosDescuento->TpoMov=='D') {               
                        $objDetail=Detail::create([
                            'document_id'=>$objDocument->id,
                            'nroLinDet'=>$objDatosDescuento->NroLinDR,
                            'detailstate_id'=>1,
                            'service_id'=>null,
                            'stretche_id'=>null,            
                            'cantidad'=>(!isset($objDatosDescuento->QtyItem))?1:$objDatosDescuento->QtyItem,                          
                            'valor'=>(!isset($objDatosDescuento->PrcItem))?1:$objDatosDescuento->PrcItem, 
                            'neto'=>$objDatosDescuento->ValorDR*-1,
                            'iva'=>null,
                            'total'=>$objDatosDescuento->ValorDR*-1,
                            // 'user_id'=>Auth::user()->id,
                            'detalle'=>'DESCUENTO :'.$objDatosDescuento->GlosaDR ,                 
                        ]);                    
                    }
                    else { 

                        $objDetail=Detail::create([
                            'document_id'=>$objDocument->id,
                            'nroLinDet'=>$objDatosDescuento->NroLinDR,
                            'detailstate_id'=>1,
                            'service_id'=>null,
                            'stretche_id'=>null,            
                            'cantidad'=>(!isset($objDatosDescuento->QtyItem))?1:$objDatosDescuento->QtyItem,                          
                            'valor'=>(!isset($objDatosDescuento->PrcItem))?1:$objDatosDescuento->PrcItem, 
                            'neto'=>$objDatosDescuento->ValorDR*-1,
                            'iva'=>null,
                            'total'=>$objDatosDescuento->ValorDR*-1,
                            // 'user_id'=>Auth::user()->id,
                            'detalle'=>'RECARGO :'.$objDatosDescuento->GlosaDR ,                 
                        ]); 
                    } 

                }
            }


            else {

                    $objDetail=Detail::create([
                        'document_id'=>$objDocument->id,
                        'detailstate_id'=>1,
                        'service_id'=>null,
                        'stretche_id'=>null,            
                        'cantidad'=>1,                          
                        'valor'=>$objDatosApi->json->Encabezado->Totales->MntTotal,
                        'neto'=>$objDatosApi->json->Encabezado->Totales->MntTotal,
                        'iva'=>0,
                        'total'=>$objDatosApi->json->Encabezado->Totales->MntTotal,
                        // 'user_id'=>Auth::user()->id,
                        'detalle'=>'DETALLE NO ESPECIFICADO' ,   
                    ]);
                                                    
            }

            //dd($fechaEmision);

         //dd($objDatosApi);
           
            // $objPayment=Payment::create([
            //                 'typedocumentpayment_id'=>2,
            //                 'exento'=> $montoExento,
            //                 'iva'=> $montoIva,
            //                 'neto'=> $montoNeto,                     
            //                 'monto'=>$montoTotal,
            //                 'fecha'=>$fechaEmision,
            //                 // 'waytopay_id'=>$request->forma_pago, 
            //                 'waytopay_id'=>1,         
            //                 // 'numero_comprobante'=>null,
            //                 'paymentstate_id'=>1,
            //                 //'user_id'=>Auth::user()->id,
            //                 'expense_id'=>$objExpense->id    
            //             ]);

            //    $montoTotal=$objDatosApi->json->Encabezado->Totales->MntTotal;
            // $montoIva=$objDatosApi->json->Encabezado->Totales->IVA;
            // $montoExento=isset($objDatosApi->json->Encabezado->Totales->MntExe)? $objDatosApi->json->Encabezado->Totales->MntExe: 0;
            // $montoNeto=$objDatosApi->json->Encabezado->Totales->MntNeto;
            // $fechaEmision=$objDatosApi->json->Encabezado->IdDoc->FchEmis;

            $objPayment=Payment::create([
                            'typedocumentpayment_id'=>2,
                            'exento'=> isset($objDatosApi->json->Encabezado->Totales->MntExe)? $objDatosApi->json->Encabezado->Totales->MntExe: 0,
                            'iva'=> $objDatosApi->json->Encabezado->Totales->IVA,
                            'neto'=> $objDatosApi->json->Encabezado->Totales->MntNeto,                    
                            'monto'=>$objDatosApi->json->Encabezado->Totales->MntTotal,
                            'fecha'=>$objDatosApi->json->Encabezado->IdDoc->FchEmis,
                            // 'waytopay_id'=>$request->forma_pago, 
                            'waytopay_id'=>1,         
                            // 'numero_comprobante'=>null,
                            'paymentstate_id'=>1,
                            //'user_id'=>Auth::user()->id,
                            'expense_id'=>$objExpense->id    
                        ]);

        $objDocument->payments()->attach( $objPayment,['Documentpaymentstate_id'=>1,'abono'=>$objDatosApi->json->Encabezado->Totales->MntTotal]);   
        return $objDocument;
    }        
}
