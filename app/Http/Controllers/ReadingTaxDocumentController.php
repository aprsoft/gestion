<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Traits\TransaccionesDte;
use App\Traits\Documentos;
use App\Models\Reading;
use App\Http\Requests\ValidacionLecturaRequest;

use Illuminate\Support\Collection;
use App\Models\Service;
use App\Models\Detail;
use App\Models\Stretche;
use App\Models\Document;
use App\Models\ResponseDte;
use App\Jobs\emisionBoletaElectronica;
use App\Jobs\CreatePdf;
use App\Clases\_DetailDocument;
use App\Clases\_Reading;
use App\Mail\DocumentMail as documentEmail;
use App\Mail\PaymentMail as paymentEmail;
use Illuminate\Support\Facades\Mail;
use App\Models\Caf;
use App\Clases\_Caf;
use App\Clases\_Taxdocument; 

class ReadingTaxDocumentController extends Controller 
{
    use TransaccionesDte,Documentos;	
 
    public function create(Request $request)
    {
        if ($request->ajax())
        {           
            $meters = Meter::all();          
            return response()->json($meters);
        }
      
        return view('readings/create/normal'); 
	}   

    // public function store(ValidacionLecturaRequest $Request,$type)
    public function store(Request $Request)
    {
        DB::beginTransaction();      
        try
            { 
            // dd('flat: store');
            if($Request->ajax()) 
            { 
                DB::beginTransaction();  
                try 
                { 
                    $date = Carbon::parse($Request->fecha)->locale('es');            
                    $fecha=$date->format('Y-m-d');
                    $mes_cobro=strtoupper($date->monthName);// mes en idioma español
                
                    $objReading=Reading::create([   
                        'meter_id'=>$Request->meter_id,
                        'mes_cobro'=>$mes_cobro,                  
                        'validate'=>2,
                        'fecha'=>$fecha,                   
                        'lectura'=>$Request->lectura_nueva,
                        // 'average'=>$Request->readingType,
                        'readingstatu_id'=>1,
                        'readingstate_id'=>1,
                    ]);  

                    $objReading->estatusPenultimaLectura($Request->meter_id,2);                    
                    $objReading->validate=1;
                    $objReading->save();                       
                    $obSummaryjDocument=Documentos::generaDocumentoLectura($objReading); 
                    // dd($obSummaryjDocument->details );                       
                    $respuestaApi=TransaccionesDte::envioDatosApi($obSummaryjDocument);
                    //dd($respuestaApi);
                                
                    if (!$respuestaApi['estado'])
                    {
                        return response()->json(['mensaje'=>$respuestaApi['descripcion'],'lectura'=>$obSummaryjDocument->meter->objLastReadingMeter()->lectura]);
                    } 
                    else
                    {
                        if (!is_null($obSummaryjDocument->meter->addresses->first()->email))
                        {
                            Mail::to($obSummaryjDocument->meter->addresses->first()->email)->send(new documentEmail($obSummaryjDocument)); 
                        }   

                        return response()->json(['mensaje'=>$respuestaApi['descripcion'],'lectura'=>$objReading->lectura]);
                    }             
                
                }
                catch(\Exception $e)
                { 
                    DB::rollback();
                    flash('Error: interrupcion de transaccion (rollback)');
                    return false;
                } 

            }
            else
            {
                flash('No es una peticion ajax');
                return redirect()->route('inicio');
            }                                                               
        }
        catch(\Exception $e)
        { 
            DB::rollback();
            flash('Error: interrupcion de transaccion (rollback)');
            return false;
        } 

    } 

    public function softDelete(Reading $reading)
    {
    
        DB::beginTransaction();
        try {

            if ($reading->isValidate()) {

                flash('No se puede eliminar una lectura que este VALIDADA y que tenga un documento tributario asociado');
                return redirect()->route('insertReading',['number_meter'=>$reading->meter_id,'type'=>1]);
            }
            else {
                    $reading->changeStatusPenultimateReading(1);
                    $reading->changeState(2);       
                    DB::commit();       
                    flash('Lectura : '.$reading->lectura. ' | Item: '.$reading->mes_cobro.' ELIMINADA');                
                    return redirect()->route('insertReading',['number_meter'=>$reading->meter_id,'type'=>1]);                                  
            }           
        }
        catch(\Exception $e) { 
            DB::rollback();
            flash('Error:');
            return redirect()->route('showMeter',$reading->meter_id);       
        }   
    }
   
    public function getLecturaAnterior($meter_id) 
    {
        $objMeter = Meter::find($meter_id);
        $LecturaAnterior=$objMeter->objLastReadingMeter();     
        return response()->json($LecturaAnterior);        
    }

    // public function creacionMasivaDocumentosConPdf() 
      //{


        //     DB::beginTransaction();
        //     try {   

        //     // $añoActual=date('Y-01-01');
        //     // $mes_cobro=Reading::where('readingstatu_id',1)->orderBy('id','desc')->first()->mes_cobro;
        //     $arrayObjMetersWithoutReadings=arrayObjMetersWithoutReadingQuery($this->mes_cobro,$this->añoActual); 

        //     $numeroFolioRequeridos=count($arrayObjMetersWithoutReadings);
        //     $cafs=Caf::where('state',1)->get();

        //     $numeroFoliosExistentes=($cafs[0]->termino+1)-($cafs[0]->actual);

        //     if (!($numeroFoliosExistentes >= $numeroFolioRequeridos)) {

        //          flash('Los folios requeridos para este tipo de procedimiento masivo no son suficientes, cargar nuevos Folios')->error();
        //                    return redirect()->route('downloads');
        //     }


        //     $arrayIdMetersWithoutReading = array();
        //     $arrayIdLastDocument = array();
        //     $taxdocument = new _Taxdocument();

        //     foreach ($arrayObjMetersWithoutReadings as $objMeter)  { // foreach 1           
        //         array_push($arrayIdMetersWithoutReading, $objMeter->numero_medidor);
        //         $objValidateCafAvailabilityByMeter=_Caf::validateCafAvailabilityByMeter($objMeter->id);
        //             if ($objValidateCafAvailabilityByMeter->folio > 0 ) { 

        //                 $lastReading=Meter::find($objMeter->id)->objLastReadingMeter()->lectura;

        //                 $objReading=(object)[   
        //                     'meter_id'=>$objMeter->id,
        //                     'mes_cobro'=>$this->mes_cobro,
        //                     'lectura'=>$lastReading,
        //                     'readingType'=> 1, // 1 verdadero
        //                 ];          

        //                 $taxdocument->createTaxdocumentByReading($objReading,$objValidateCafAvailabilityByMeter); 
        //                 array_push($arrayIdLastDocument,$taxdocument->iDLastSummaryDocument);   //retarda mucho 

                    
                                
        //             }
        //             else {
                                    
        //                    flash('Los folios para este tipo de documento se han terminado, cargar nuevos CAF')->error();
        //                    return redirect()->route('downloads');
        //             } // end IF ELSE 1                          
        //     } //end Foreach 1

            
        // 	 DB::commit();
        //     $job= new CreatePdfsMasive($arrayIdLastDocument);               
        //      dispatch($job);     

        
        //      return redirect()->route('downloads');
        //         }
        //     catch(Exception $e)
        //     { 
        //     DB::rollback();
        //     return false;
        //     }  
        // } 


    

} 
