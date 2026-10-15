<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Meter;
use App\Models\CustomerMeter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Database\Eloquent\Builder;

class MeterController extends Controller
{
    public function indexMicrometers(Request $request) {

        if ($request->ajax()) {
           
    // dd(883);
            $meters=Meter::activos();
            //  $meters=Meter::query()->where('estado_medidor','ACTIVO')->get();


            return DataTables()->of($meters)

                 ->editColumn('id', function($meters) {
                    
                    return (string)$meters->id;
                })

                ->editColumn('numero_medidor', function($meters) {
                    
                    return (string)$meters->numero_medidor;
                })
                // ->editColumn('cliente', function($meters) {

                //     // return $meters->customer->first()->fullName;
                //     return 0;

                // })

                ->editColumn('cliente', function($meters) {
                    return $meters->customer->first()?->fullName ?? 'Contactar al Administrador';
                })

                ->editColumn('estado_medidor', function($meters) {

                    return  $meters->estado_medidor;
                })

                ->addColumn('action',function($meters) {

                    $meter_id=$meters->id;
                    return view('meters.micrometers.action',compact('meter_id'));
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('meters.micrometers.index');
    }

      public function indexMicrometersPayment(Request $request) {
        if ($request->ajax()) {

            // $meters=Meter::whereIn('estado_medidor',['ACTIVO','SUSPENDIDO'])->get();
            $contratos=CustomerMeter::join('meters','meters.id','customer_meter.meter_id')
                                    ->where('estado_contrato',1)
                                    ->whereIN('estado_medidor',['ACTIVO','SUSPENDIDO'])
                                    ->get();




            return DataTables()->of($contratos)

                // ->editColumn('rut', function($contratos) {
                //     return $contratos->customer->first()->rol;

                // })

                ->editColumn('numero_medidor', function($contratos) {

                    return (string)$contratos->meter->numero_medidor;
                })

                ->editColumn('cliente', function($contratos) {

                     return $contratos->customer->fullName;
                    //return 0;
                })

                ->addColumn('action',function($contratos) {

                    $meter_id=$contratos->meter->id;
                    //$customer_id=1;

                    return view('payments.meters.action',compact('meter_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('payments.meter.index');
    }

    public function indexSupplyCut(Request $request) {

        if ($request->ajax()) {


            $SupplyCut = Document::join('meters','documents.meter_id','meters.id')
                ->join('customers','customers.id','documents.customer_id')
                ->join('details','details.document_id','documents.id')
                ->where('documents.estado_documento','VIGENTE')
                ->where('documents.condicion_documento','MOROSO')
                ->whereNotNull('documents.meter_id')
                ->select(
                    'meters.id as meter_id',
                    'meters.numero_medidor',
                    'meters.estado_medidor',
                    DB::raw('count(distinct documents.id) as numero_documentos_morosos'),
                    DB::raw('sum(details.total) as monto_moroso'),
                    DB::raw('concat_ws(" ",customers.nombres, customers.apellido_paterno, customers.apellido_materno) as cliente')
                )
                ->groupBy(
                    'meters.id',
                    'meters.numero_medidor',
                    'meters.estado_medidor',
                    'customers.nombres',
                    'customers.apellido_paterno',
                    'customers.apellido_materno'
                )
                ->havingRaw('COUNT(DISTINCT documents.id) > 3');


            return DataTables()->of($SupplyCut)

                ->editColumn('numero_medidor', function($defaultersMeters) {
                    return (string)$defaultersMeters->numero_medidor;
                })
                ->editColumn('cliente', function($defaultersMeters) {

                    return $defaultersMeters->cliente;
                })
                ->editColumn('estado_medidor', function($defaultersMeters) {
                    return  $defaultersMeters->estado_medidor;
                })
                ->editColumn('numero_documentos_morosos', function($defaultersMeters) {
                    $meter_id = $defaultersMeters->meter_id;

                    return Document::where('meter_id',$meter_id)
                        ->where('condicion_documento','MOROSO')
                        ->count();
                })
                ->editColumn('monto_moroso', function($defaultersMeters) {

                     return  $defaultersMeters->monto_moroso;
                })
                ->editColumn('detalle', function($defaultersMeters) {

                    $documentos_morosos=Document::where('meter_id',$defaultersMeters->meter_id)
                        ->where('condicion_documento','MOROSO')
                        ->count();

                    return  ($documentos_morosos > 3)?'CORTE EN TRAMITE':'';
                })                
                ->filterColumn('cliente', function ($query, $keyword) {
                    $query->whereRaw(
                        "concat_ws(' ',customers.nombres,customers.apellido_paterno,customers.apellido_materno) like ?",
                        ["%{$keyword}%"]
                    );
                })
                ->filterColumn('numero_medidor', function ($query, $keyword) {
                        $query->where('meters.numero_medidor', 'like', "%{$keyword}%");
                })                
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('meters.micrometers.cut.index');
    }

    public function indexDefaulters(Request $request) {

        if ($request->ajax()) {


            // $defaultersMeters=Document::join('meters','documents.meter_id','meters.id')
            //               ->join('customers','customers.id','documents.customer_id')
            //               ->join('details','details.document_id','documents.id')
            //               ->where('estado_documento','VIGENTE')
            //               ->where('condicion_documento','MOROSO')
            //               ->whereNotNull('meter_id')
            //               ->select('meters.id as meter_id',DB::raw('sum(details.total) as monto_moroso'),'meters.numero_medidor as numero_medidor',
            //                 'meters.estado_medidor as estado_medidor',DB::raw('concat(customers.nombres," ",customers.apellido_paterno," ",customers.apellido_materno) as cliente'))
            //               ->groupBy('numero_medidor','cliente')
            //               ->get();

            $defaultersMeters = Document::join('meters','documents.meter_id','meters.id')
                ->join('customers','customers.id','documents.customer_id')
                ->join('details','details.document_id','documents.id')
                ->where('documents.estado_documento','VIGENTE')
                ->where('documents.condicion_documento','MOROSO')
                ->whereNotNull('documents.meter_id')
                ->select(
                    'meters.id as meter_id',
                    'meters.numero_medidor',
                    'meters.estado_medidor',
                    DB::raw('count(distinct documents.id) as numero_documentos_morosos'),
                    DB::raw('sum(details.total) as monto_moroso'),
                    DB::raw('concat_ws(" ",customers.nombres, customers.apellido_paterno, customers.apellido_materno) as cliente')
                )
                ->groupBy(
                    'meters.id',
                    'meters.numero_medidor',
                    'meters.estado_medidor',
                    'customers.nombres',
                    'customers.apellido_paterno',
                    'customers.apellido_materno'
                );
                // ->havingRaw('COUNT(DISTINCT documents.id) > 3');
                




            return DataTables()->of($defaultersMeters)


                ->editColumn('numero_medidor', function($defaultersMeters) {
                    return (string)$defaultersMeters->numero_medidor;
                })
                ->editColumn('cliente', function($defaultersMeters) {

                    return $defaultersMeters->cliente;
                })
                ->editColumn('estado_medidor', function($defaultersMeters) {
                    return  $defaultersMeters->estado_medidor;
                })
                ->editColumn('numero_documentos_morosos', function($defaultersMeters) {
                    $meter_id = $defaultersMeters->meter_id;

                    return Document::where('meter_id',$meter_id)
                        ->where('condicion_documento','MOROSO')
                        ->count();
                })
                ->editColumn('monto_moroso', function($defaultersMeters) {

                     return  $defaultersMeters->monto_moroso;
                })
                ->editColumn('detalle', function($defaultersMeters) {

                    $documentos_morosos=Document::where('meter_id',$defaultersMeters->meter_id)
                        ->where('condicion_documento','MOROSO')
                        ->count();

                    return  ($documentos_morosos > 3)?'CORTE EN TRAMITE':'';
                })                
                ->filterColumn('cliente', function ($query, $keyword) {
                    $query->whereRaw(
                        "concat_ws(' ',customers.nombres,customers.apellido_paterno,customers.apellido_materno) like ?",
                        ["%{$keyword}%"]
                    );
                })
                ->filterColumn('numero_medidor', function ($query, $keyword) {
                        $query->where('meters.numero_medidor', 'like', "%{$keyword}%");
                })                
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('meters.micrometers.defaulters.index');
    }

    public function show(Meter $meter) {
        return view('meter.show',compact('meter'));
    }

    public function updateEmail(Request $request,Meter $meter) {
        try {
            $validated = $request->validate([
                'email_medidor' => 'email:rfc,dns',
                ]);

            $meter->update($request->all());
            return response()->json(['mensaje'=>$meter->email_medidor]);

        } catch (\Exception $validated) {

            return response()->json($validated->getMessage(), 422);
        }
    }
}
