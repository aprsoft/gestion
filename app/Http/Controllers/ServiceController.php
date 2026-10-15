<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;


class ServiceController extends Controller
{

    public function index(Request $request) {

        if ($request->ajax()){

            $services=Service::where('estado_servicio',1)->where('tipo_servicio',2)->get();

            return DataTables()->of($services)
                ->editColumn('id', function($services) {
                    return  $services->id;
                })
                ->editColumn('nombre', function($services) {
                    return $services->name;
                })
                ->editColumn('valor', function($services) {
                    return  $services->valor;
                })
                ->addColumn('action',function($services) {
                    $service_id=$services->id;
                    return view('services.action',compact('service_id'));
                })
                // ->rawColumns(['action'])
                // ->toJson();
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('services.index');
    }

    public function indexServicesCreateDocument(Request $request) {

        if ($request->ajax()){

            $services=Service::where('estado_servicio',1)->where('tipo_servicio',2)->get();

            return DataTables()->of($services)
                ->editColumn('id', function($services) {
                    return  $services->id;
                })
                ->editColumn('nombre', function($services) {
                    return $services->name;
                })
                ->editColumn('valor', function($services) {
                    return  $services->valor;
                })
                ->addColumn('action',function($services) {
                    $service_id=$services->id;

                    return view('services.document.action',compact('service_id','services'));
                })
                // ->rawColumns(['action'])
                // ->toJson();
                ->rawColumns(['actions'])
                ->make(true);
        }

        return view('services.index');
    }

    public function show(Service $service) {

        return view('services.show',compact('service'));
    }

    public function create() {
        return view('services/create');
    }

    public function store(Request $request) {

        $request->validate([
            'name' => 'required|unique:services|max:255',
            'valor' => 'required|numeric',
        ]);

       $objService=Service::create([
            'name'=>$request->name,
            'valor'=>$request->valor,
        ]);

        flash($objService->name.' fue creado correctamente')->important();
        return redirect()->route('services.index');
    }

    public function edit(Service $service) {

        return view('services/edit',compact('service'));
    }

    public function update(Request $request,Service $service) {

        $request->validate([
            'valor' => 'numeric'
        ]);

         $service->name=$request->name;
         $service->valor=$request->valor;
         $service->save();
         return redirect()->route('services.index');
    }

     public function updateValor(Request $request) {

        $request->validate([
            'valor' => 'numeric'
        ]);

        //  $service->name=$request->name;
        $service=Service::find($request->id);
        $service->valor=$request->valor;
        $service->save();

        return response()->json();
    }

    public function destroy(Service $service){
        $service->estado_servicio=2;
        $service->save();

        flash('Servicio eliminado correctamente')->important();
        return redirect()->route('services.index');
    }
}
