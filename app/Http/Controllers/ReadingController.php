<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Reading;
use App\Models\Meter;
use App\Models\Document;


use Illuminate\Support\Facades\DB;

class ReadingController extends Controller
{
	public function indexReadingsMicrometer(Request $request,Meter $meter) 
    {
		if ($request->ajax()){

            $readings=$meter->readings;

            return DataTables()->of($readings)
                ->editColumn('id', function($readings){
                    return $readings->id;
                })
                ->editColumn('lectura', function($readings){
                    return $readings->lectura;
                })
				->editColumn('mes_cobro', function($readings){
                    return $readings->mes_cobro;
                })
				->editColumn('fecha', function($readings){
                    return $readings->fecha;
                })
                ->editColumn('condicion_lectura', function($readings){
                    return $readings->condicion_lectura;
                })
                ->editColumn('validate', function($readings){
                    return  $readings->validate;
                })
                ->addColumn('action',function($readings){
					$document=Document::where('reading_id',$readings->id)->first();
                    if (!is_null($document)){
                        $document_id=$document->id;
                        return view('readings.micrometer.action',compact('document_id'));
                    }
                })
                // ->rawColumns(['action'])
                // ->toJson();
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('readings.micrometer.index',compact('meter'));
	}

	public function indexReadingsMacrometer(Request $request,Meter $meter) {
        //...code
	}

    public function store(Request $request) {

		$date = Carbon::parse($request->fecha)->locale('es');
		$fecha=$date->format('Y-m-d');
		$mes_cobro=strtoupper($date->monthName);// mes en idioma español

		return Reading::create([
			'meter_id'=>$request->meter_id,
			'mes_cobro'=>$mes_cobro,
			'validate'=>2,
			'fecha'=>$fecha,
			'lectura'=>$request->lectura_nueva,
			// 'average'=>$request->readingType,
            'estado_lectura'=>1,
            'condicion_lectura'=>1,
		]);
	}

    public static function inicio($meter_id) {

		$objReading=Reading::create([
			'meter_id'=>$meter_id,
			'mes_cobro'=>'INICIO',
            'estado_lectura'=>1,
            'condicion_lectura'=>1,
            'fecha'=>date('Y-m-d'),
			'validate'=>1,
			'lectura'=>0,
			'average'=>0,
		]);

		return redirect()->route('contracts.index',1);
	}

    // public static function reInicio($meter_id) {

    
    //     $objReading=Reading::where('meter_id',$meter_id)
    //         ->where('estado_lectura','VIGENTE')
    //         ->where('condicion_lectura','EN PROCESO')
    //         ->where('validate','VALIDADA')
    //         ->orderBy('id','desc')
    //         ->first();

    //     $objReading->update([
    //         'lectura'=>0,
    //         'condicion_lectura'=>'PROCESADA',
    //         'fecha'=>date('Y-m-d')
    //     ]);


	// 	Reading::create([
	// 		'meter_id'=>$meter_id,
	// 		'mes_cobro'=>'REINICIO',
    //         'estado_lectura'=>'VIGENTE',
    //         'condicion_lectura'=>'EN PROCESO',
    //         'fecha'=>date('Y-m-d'),
	// 		'validate'=>'VALIDADA',
	// 		'lectura'=>0,
	// 		'average'=>0,
	// 	]);

	// 	return redirect()->route('readings.micrometer.index',$meter_id);
	// }

    public static function reInicio($meter_id) {
    try {
        $objReading = Reading::where('meter_id', $meter_id)
            ->where('estado_lectura', 'VIGENTE')
            ->where('condicion_lectura', 'EN PROCESO')
            ->where('validate', 'VALIDADA')
            ->orderBy('id', 'desc')
            ->first();

        if ($objReading) {
            $objReading->update([
                'lectura' => 0,
                'condicion_lectura' => 'PROCESADA',
                'fecha' => date('Y-m-d')
            ]);
        }

        Reading::create([
            'meter_id' => $meter_id,
            'mes_cobro' => 'REINICIO',
            'estado_lectura' => 'VIGENTE',
            'condicion_lectura' => 'EN PROCESO',
            'fecha' => date('Y-m-d'),
            'validate' => 'VALIDADA',
            'lectura' => 0,
            'average' => 0,
        ]);

        return redirect()->route('readings.micrometer.index', $meter_id);
        
    } catch (\Throwable $e) {
        // Puedes registrar el error o manejarlo según tus necesidades
        report($e); // Opcional: para que Laravel lo registre en el log
        return back()->withErrors(['error' => 'No se pudo reiniciar la lectura.']);
    }
}


	// public function getLecturaAnterior($meter_id) {

    //     $objMeter=Meter::find($meter_id);
    //     $readings=Reading::where('id',$meter_id)->where('estado_lectura',1)->get();

    //     $LecturaAnterior=($readings->count()==1)?$objMeter->objUltimaLectura():$objMeter->objPenultimaLectura();

    //     return response()->json($LecturaAnterior);
    // }

    public function getLecturaAnterior($meter_id) {

        $objMeter=Meter::find($meter_id);
        //$readings=Reading::where('id',$meter_id)->where('estado_lectura',1)->get();

        $LecturaAnterior=$objMeter->objUltimaLectura();

        return response()->json($LecturaAnterior);
    }
}



