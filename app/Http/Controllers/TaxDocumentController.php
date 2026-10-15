<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TaxDocumentController extends Controller
{
   

   public function store() {


        DB::beginTransaction();
        try {   

 
            $service=Service::where('name','CARGO FIJO')->get(); 


            foreach ($this->arrayObjLecturasNoProcesadas as $lecturaNoProcesada) { 

            
                $lecturaNoProcesada->changeValidateReading(1);
                $objCaf=Caf::where('state',1)->where('typefolio_id',2)->get();
                $objUltimoDocumento=document::get()->last();                

                // Crea resumen del documento
                    $objSummaryDocument=Document::create([  

                        'parent_id'=>null,
                        'expense_id'=>null,
                        'meter_id'=>$lecturaNoProcesada->meter_id,  
                        'customer_id'=>$lecturaNoProcesada->meter->customers[0]->id,
                        'reading_id'=>$lecturaNoProcesada->id,                  
                        'documentstate_id'=>1,
                        'documentstatu_id'=>2,
                        'caf_id'=>$objCaf[0]->id,
                        'agreement_id'=>null,
                        'applicationstate_id'=>null,
                        'typedocument_id'=>11,
                        'typefolio_id'=>$lecturaNoProcesada->meter->addresses[0]->typefolio_id,
                      // 'typefolio_id'=>2,
                        'user_id'=>null,
                        'folio'=>$objCaf[0]->actual,
                        'fecha'=>date('Y-m-d'),
                        'numero_orden'=>null,       
                        'nota'=>null,           
                        'fecha_pago'=>null, 
                        'previoustypedocument_id'=>null,
                        'fecha_traspaso'=>null, 
                    ]);                

                    if (!(is_null($lecturaNoProcesada->document->objDocumentBeforeCommit()))) {              

                        if ($lecturaNoProcesada->document->objDocumentBeforeCommit()->documentstatu_id ==2) {

                            $lecturaNoProcesada->document->changePreviousDocumentStatus(3);
                        }
                            
                    }  // Cambia estado de la lectura anterior a MOROSO si es que esta PENDIENTE                 

            
                // Crea detalle (cargo fijo)
                    $objDetailDocument=Detail::create([
                        'document_id'=>$objSummaryDocument->id,
                        'detailstate_id'=>1,
                        'service_id'=>1,
                        'stretche_id'=>null,            
                        'cantidad'=>1,                          
                        'valor'=>$service[0]->valor,
                        'neto'=>$service[0]->valor,
                        'iva'=>null,
                        'total'=>null,
                        'detalle'=>$service[0]->name,                 
                    ]); 
                

                $diferencialLecturas=$lecturaNoProcesada->meter->differentialLastReadings();
         
                // CON SUBSIDIO 
                    if ( $lecturaNoProcesada->meter->benefits->count() > 0 ) {                    

                        if ( $lecturaNoProcesada->meter->benefits[0]->subsidytype_id == 1 ) {
                        
                            $diferencialLecturas=$diferencialLecturas - $lecturaNoProcesada->meter->benefits[0]->monto;
                           
                            if ( $diferencialLecturas > 0 ) {
                     
                                foreach ($lecturaNoProcesada->meter->calculoMontoLectura($diferencialLecturas) as $key=>$metrosTramo) {

                                    $objDetailDocument=Deatail::create([
                                        'document_id'=>$objSummaryDocument->id,
                                        'detailstate_id'=>1,
                                        'service_id'=>null,
                                        'stretche_id'=>Stretche::where('id',$key+2)->select('id')->get()[0]->id,         
                                        'cantidad'=>$metrosTramo,                           
                                        'valor'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor,
                                        'neto'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'iva'=>0,
                                        'total'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'detalle'=>Stretche::where('id',$key+2)->select('name')->get()[0]->name,                
                                    ]);                       
                                } // endForeach 

                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>null,
                                    'stretche_id'=>null,         
                                    'cantidad'=>$lecturaNoProcesada->meter->benefits[0]->monto,                         
                                    'valor'=>0,
                                    'neto'=>0,
                                    'iva'=>0,
                                    'total'=>0,
                                    'detalle'=>'SUBSIDIO POR : ' .$lecturaNoProcesada->meter->benefits[0]->monto.' MTS(3) INICIALES',                
                                ]);                             
                            }
                            elseif ( $diferencialLecturas <= 0 ) {

                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>null,
                                    'stretche_id'=>null,         
                                    'cantidad'=>$lecturaNoProcesada->meter->benefits[0]->monto,                           
                                    'valor'=>0,
                                    'neto'=>0,
                                    'iva'=>0,
                                    'total'=>0,
                                    'detalle'=>'SUBSIDIO POR : ' .$lecturaNoProcesada->meter->benefits[0]->monto.' MTS(3) INICIALES',                
                                ]); 

                            
                            }
                        } // END subsidytype_id == 1 (METROS)

                        if ( $lecturaNoProcesada->meter->benefits[0]->subsidytype_id == 2 ) {                
                           
                            if ( $diferencialLecturas > 0 ) {


                                
                                foreach ($lecturaNoProcesada->meter->calculoMontoLectura($diferencialLecturas) as $key=>$metrosTramo) {

                                   $objDetailDocument=Detail::create([
                                        'document_id'=>$objSummaryDocument->id,
                                        'detailstate_id'=>1,
                                        'service_id'=>null,
                                        'stretche_id'=>Stretche::where('id',$key+2)->select('id')->get()[0]->id,         
                                        'cantidad'=>$metrosTramo,                           
                                        'valor'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor,
                                        'neto'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'iva'=>0,
                                        'total'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'detalle'=>Stretche::where('id',$key+2)->select('name')->get()[0]->name,                
                                    ]);            

                                    
                                } // endForeach 

                                $montoDocumento = $objSummaryDocument->sumaTotal();
                                $montoSubsidio = $lecturaNoProcesada->meter->benefits[0]->monto;
                                $montoTotal = $montoDocumento -  $montoSubsidio;


                                // if ($montoTotal >= $service[0]->valor) {

                                //     $objDetailDocument=Detail::create([
                                //         'document_id'=>$objSummaryDocument->id,
                                //         'detailstate_id'=>1,
                                //         'service_id'=>11,
                                //         'stretche_id'=>null,         
                                //         'cantidad'=>1,                           
                                //         'valor'=>$lecturaNoProcesada->meter->benefits[0]->monto*-1,
                                //         'neto'=>$lecturaNoProcesada->meter->benefits[0]->monto*-1,
                                //         'iva'=>0,
                                //         'total'=>$lecturaNoProcesada->meter->benefits[0]->monto*-1,
                                //         'detalle'=>'SUBSIDIO INTERNO POR CONSUMO, POR UN MAXIMO DE $ '.number_format($lecturaNoProcesada->meter->benefits[0]->monto,0,',','.'),                 
                                //     ]);                                   
                                // }

                                    if ($montoTotal >= $service[0]->valor) {

                                    $objDetailDocument=Detail::create([
                                        'document_id'=>$objSummaryDocument->id,
                                        'detailstate_id'=>1,
                                        'service_id'=>11,
                                        'stretche_id'=>null,         
                                        'cantidad'=>1,                           
                                        'valor'=>$lecturaNoProcesada->meter->benefits[0]->monto,
                                        'neto'=>$lecturaNoProcesada->meter->benefits[0]->monto,
                                        'iva'=>0,
                                        'total'=>$lecturaNoProcesada->meter->benefits[0]->monto,
                                        'detalle'=>'SUBSIDIO INTERNO POR CONSUMO, POR UN MAXIMO DE $ '.number_format($lecturaNoProcesada->meter->benefits[0]->monto,0,',','.'),                 
                                    ]);                                   
                                }
                                elseif ($montoTotal <= $service[0]->valor) {

                                    $descuento=$lecturaNoProcesada->meter->benefits[0]->monto;
                                    $diferencia=$service[0]->valor - ($montoDocumento-$descuento);
                                    $descuento = $descuento-$diferencia;

                                   $objDetailDocument=Detail::create([
                                        'document_id'=>$objSummaryDocument->id,
                                        'detailstate_id'=>1,
                                        'service_id'=>11,
                                        'stretche_id'=>null,         
                                        'cantidad'=>1,                           
                                        'valor'=>$descuento*-1, 
                                        'neto'=>$descuento*-1, 
                                        'iva'=>0,
                                        'total'=>$descuento*-1, 
                                        'detalle'=>'SUBSIDIO POR CONSUMO, POR UN MAXIMO DE $ '.number_format($lecturaNoProcesada->meter->benefits[0]->monto,0,',','.'),                  
                                    ]);                                     
                                }
                                                     
                            }
                            elseif ( $diferencialLecturas == 0 ) {

                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>11,
                                    'stretche_id'=>null,         
                                    'cantidad'=>1,                           
                                    'valor'=>0,
                                    'neto'=>0,
                                    'iva'=>0,
                                    'total'=>0,
                                    'detalle'=>'SUBSIDIO POR CONSUMO, POR UN MAXIMO DE $'.$lecturaNoProcesada->meter->benefits[0]->monto,                
                                ]); 
                            }                       
                        } // END subsidytype_id == 2 (MONTO)

                        if ( $lecturaNoProcesada->meter->benefits[0]->subsidytype_id == 4 ) {                
                           
                            if ( $diferencialLecturas > 0 ) {

                                // dd('$diferencialLecturas > 0 CON SUBSIDIO');
                                foreach ($lecturaNoProcesada->meter->calculoMontoLectura($diferencialLecturas) as $key=>$metrosTramo) {

                                    $objDetailDocument=Detail::create([
                                        'document_id'=>$objSummaryDocument->id,
                                        'detailstate_id'=>1,
                                        'service_id'=>null,
                                        'stretche_id'=>Stretche::where('id',$key+2)->select('id')->get()[0]->id,         
                                        'cantidad'=>$metrosTramo,                           
                                        'valor'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor,
                                        'neto'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'iva'=>0,
                                        'total'=>Stretche::where('id',$key+2)->select('valor')->get()[0]->valor*$metrosTramo,
                                        'detalle'=>Stretche::where('id',$key+2)->select('name')->get()[0]->name,                
                                    ]);            

                                 
                                } // endForeach 

                                // $document=Document::find($objSummaryDocument->id);
                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>11,
                                    'stretche_id'=>null,         
                                    'cantidad'=>1,                           
                                    'valor'=>$objSummaryDocument->sumaTotal()*-1,
                                    'neto'=>$objSummaryDocument->sumaTotal()*-1,
                                    'iva'=>0,
                                    'total'=>$objSummaryDocument->sumaTotal()*-1,
                                    'detalle'=>'SUBSIDIO TOTAL POR $ '.  number_format($objSummaryDocument->sumaTotal(),0,',','.'),                
                                ]);  

                              ;
                                $objSummaryDocument->changeStatus(9);
                             
                            }
                            elseif ( $diferencialLecturas == 0 ) {

                            
                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>11,
                                    'stretche_id'=>null,         
                                    'cantidad'=>1,                           
                                    'valor'=>$objSummaryDocument->sumaTotal()*-1,
                                    'neto'=>$objSummaryDocument->sumaTotal()*-1,
                                    'iva'=>0,
                                    'total'=>$objSummaryDocument->sumaTotal()*-1,
                                    'detalle'=>'SUBSIDIO TOTAL POR $ '. number_format($objSummaryDocument->sumaTotal(),0,',','.'),                
                                ]);  

                           


                            }                           
                        } // END subsidytype_id == 4 (TOTAL)

                        // Decremento meses
                        if ($lecturaNoProcesada->meter->benefits[0]->saldo_meses > 0) {

                            $lecturaNoProcesada->meter->benefits[0]->discountMonthsSubsidy();                        
                        } 
                    } 

                // SIN SUBSIDIO                         
                    else {                  
                        
                        if ( $diferencialLecturas > 0 ) {
                            foreach ($lecturaNoProcesada->meter->calculoMontoLectura($diferencialLecturas) as $key=>$metrosTramo) {

                                $objDetailDocument=Detail::create([
                                    'document_id'=>$objSummaryDocument->id,
                                    'detailstate_id'=>1,
                                    'service_id'=>null,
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
                    }

                // CON CONVENIO
                    if ($lecturaNoProcesada->meter->agreements->count() > 0) {                  

                        $objDetailDocument=Detail::create([
                            'document_id'=>$objSummaryDocument->id,
                            'detailstate_id'=>1,
                            'service_id'=>9,
                            'stretche_id'=>null,         
                            'cantidad'=>1,                           
                            'valor'=>$lecturaNoProcesada->meter->agreements[0]->monto /$lecturaNoProcesada->meter->agreements[0]->cuotas,
                            'neto'=>$lecturaNoProcesada->meter->agreements[0]->monto /$lecturaNoProcesada->meter->agreements[0]->cuotas,
                            'iva'=>0,
                            'total'=>$lecturaNoProcesada->meter->agreements[0]->monto / $lecturaNoProcesada->meter->agreements[0]->cuotas,
                            'detalle'=>'CONVENIO x $'
                            .$lecturaNoProcesada->meter->agreements[0]->monto.
                            ': cuota '
                            .(($lecturaNoProcesada->meter->agreements[0]->cuotas+1) - $lecturaNoProcesada->meter->agreements[0]->saldo_cuotas).
                            ' de '
                            .$lecturaNoProcesada->meter->agreements[0]->cuotas
                             ,                
                        ]);             
                          
                        if ($lecturaNoProcesada->meter->agreements[0]->saldo_cuotas > 0) {

                            $lecturaNoProcesada->meter->agreements[0]->discountMonthsAgreements();                        
                        } 
                    }

            } // end foreach 1  

            self::incrementarFolio(2);

            $tipoFolio=$lecturaNoProcesada->meter->addresses[0]->typefolio_id;
            emisionDte($tipoFolio);

            DB::commit();
            return true;
        }
        catch(Exception $e) { 
            DB::rollback();
            return false;
        }           // end catch
    } // end public function createTaxdocumentByReading

    

    public static function incrementarFolio($typefolio_id=2) {

        $arrayObjCaf=Caf::where('typefolio_id',$typefolio_id)->where('state','VIGENTE')->get();  
        $ObjCaf=Caf::find($arrayObjCaf[0]->id);     

        if ($ObjCaf->actual  <= $ObjCaf->termino) {

            $folioActual=$ObjCaf->actual;
            $ObjCaf->actual=$ObjCaf->actual+1;
            $ObjCaf->saldo=$ObjCaf->saldo-1;
            $ObjCaf->save();        

            return $folioActual;                
        }
        elseif ($ObjCaf->actual  > $ObjCaf->termino)  {              

            $ObjCaf->state='NO VIGENTE';
            $ObjCaf->save();
            return false;
        } 
    }

    public function validacionCaf() {
        
        $arrayObjLecturasNoProcesadas=$this->arrayObjLecturasNoProcesadas;

        if (isset(Caf::currentCaf(2)[0]->saldo)) {

            $saldo=Caf::currentCaf(2)[0]->saldo;
            $foliosRequeridos=count($arrayObjLecturasNoProcesadas);
            if ($saldo-$foliosRequeridos < 0) {

                return false;
            }
            else {
                return true;
            }
        }
        else {

            return false;
        }       
    }

  
    public function show($id)
    {
        //
    }

   
    public function destroy($id)
    {
        //
    }



    public function crearResumen($id)
    {
        //
    }
}
