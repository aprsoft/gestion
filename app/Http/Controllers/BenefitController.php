<?php

namespace App\Http\Controllers;


use App\Models\Benefit;
use App\Models\Meter;
use App\Models\Subsidytype;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BenefitController extends Controller
{

    public function index(Request $request){

        if ($request->ajax()) {

            $benefits=Benefit::where('estado_subsidio','VIGENTE')->get();

            return DataTables()->of($benefits)

                ->editColumn('numero_medidor', function($benefits) {
                    return $benefits->meter->numero_medidor;
                })
                ->editColumn('condicion_subsidio', function($benefits) {
                    return $benefits->condicion_subsidio;
                })
                ->editColumn('tipo_subsidio', function($benefits) {
                    return $benefits->tipo_subsidio;
                })
                ->editColumn('cliente', function($benefits) {

                    return (is_null($benefits->meter->customer))?'NO INDENTIFICADO':$benefits->meter->customer->first()->fullName;
                    // return $benefits->meter->customer->first()->fullName;
                })
                ->editColumn('monto', function($benefits) {

                    return ($benefits->monto==0)?'TOTAL':$benefits->monto;
                })
                ->editColumn('meses', function($benefits) {

                    return ($benefits->meses==0)?'INDEFINIDO':$benefits->meses;
                })
                ->addColumn('action',function($benefits) {
                    $benefit_id=$benefits->id;
                    return view('benefits.action',compact('benefit_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
        }

        return view('benefits.index');

    }

    public function create(){

        $meters=Meter::all();
        $subsidytypes=Subsidytype::all();

        return view('benefits/create',compact('meters','subsidytypes'));
    }


    public function store(Request $request){

        DB::beginTransaction();
        try {
            //

            $meter=Meter::find($request->meter_id);
            // dd($meter->benefits);
            if(isset($meter->benefits)){

                flash('Solo puede existir un subsidio vigente, elimine el subsidio anterior y registre uno nuevo');
                return redirect()->route('benfits.index');
            }
            //  dd($request->all());
            $objBenefit= Benefit::create([
                'meter_id'=>$request->meter_id,
                // 'rut'=>$request->rut,
                // 'nombres'=>$request->nombres,
                // 'apellido_paterno'=>$request->apellido_paterno,
                // 'apellido_materno'=>$request->apellido_materno,
                'monto'=>($request->monto=='TOTAL')?0:$request->monto,
                'meses'=>($request->meses=='INDEFINIDO')?0:$request->meses,
                'saldo_meses'=>($request->meses=='INDEFINIDO')?0:$request->meses,
                'estado_subsidio'=>1,
                'condicion_subsidio'=>$request->condicion_subsidio,
                 'tipo_subsidio'=>$request->tipo_subsidio,
                // 'fecha'=>$request->fecha,

            ]);

            DB::commit();
            // dd($objBenefit);

            flash('El nuevo subsidio fue creado exitosamente')->important();
            return redirect()->route('benefits.index');
        }catch(\Exception $e) {

            flash('Error:Contacte al administrador del sistema.')->error()->important();
            return redirect()->route('benefits.index');
        }
    }

    public function update(Benefit $benefit){
        // dd('t');
        $benefits=Benefit::find($benefit->id);
        $benefits->benefitstate_id=2;
        $benefits->save();

        return redirect()->route('customers');
    }


    public function delete(Benefit $benefit) {

        $benefit->estado_subsidio=2;
        $benefit->save();
        return redirect()->route('benefits.index');
    }
}
