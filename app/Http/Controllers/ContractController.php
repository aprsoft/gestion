<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CustomerMeter;
use App\Models\Customer;
use App\Models\Meter;
use App\Http\Controllers\AddressesController;
use App\Http\Requests\contract\CreateContractRequest;
use App\Http\Requests\contract\EditContractRequest;
use App\Rules\MeterWithPendingDocuments;
use App\Rules\IsCurrentContract;;
use App\Rules\UniqueRol;
use App\Rules\validateRol;
use Illuminate\Support\Facades\DB;
use Freshwork\ChileanBundle\Rut;
use Illuminate\Support\Facades\Log;


class ContractController extends Controller
{
    public function index(Request $request,$estado) {
        if ($request->ajax()) {

            $contracts=CustomerMeter::ContractStatus($estado);
            

            return DataTables()->of($contracts)
                ->editColumn('numero_contrato', function($contracts) {
                    return  (string)$contracts->id;
                })
                ->editColumn('cliente', function($contracts) {
                    return is_null($contracts->customer)?'POR DEFINIR':$contracts->customer->fullName;
                })
                ->editColumn('numero_medidor', function($contracts) {
                    return  is_null($contracts->meter)?'POR DEFINIR':(string)$contracts->meter->numero_medidor;
                })
                 ->editColumn('direccion_medidor', function($contracts) {
                    return  is_null($contracts->meter)?'POR DEFINIR':(string)$contracts->meter->direccion_medidor;
                })
                ->editColumn('rut', function($contracts) {
                    return is_null($contracts->customer)?'POR DEFINIR':$contracts->customer->rol;
                })
                ->editColumn('estado_medidor', function($contracts) {
                    return  is_null($contracts->meter)?'POR DEFINIR':(string)$contracts->meter->estado_medidor;
                })
                ->editColumn('estado_contrato', function($contracts) {
                    return  $contracts->estado_contrato;
                })
                 ->editColumn('email_cliente', function($contracts) {
                    return  $contracts->customer->email_cliente;
                })
                ->editColumn('fecha_incorporacion', function($contracts) {
                    return  $contracts->fecha_incorporacion;
                })
                ->addColumn('action',function($contracts) {
                    $contract_id=$contracts->id;
                    return view('contracts.action',compact('contract_id'));
                })
                // ->rawColumns(['action'])
                // ->toJson();
                ->rawColumns(['actions'])
                ->make(true);
        }
        return view('contracts.index');
    }

    public function create(){
         $meters = Meter::where('estado_medidor', 'ACTIVO')       
                        ->get();
        $clientes=Customer::all();
        $medidores=Meter::get();
        $numero_medidor=(Meter::ActivosReservados()->count()==0)?
        1:Meter::ActivosReservados()->last()->numero_medidor+1;

        return view('contracts.create',compact('numero_medidor','clientes','medidores','meters'));
    }

    public function store(Request $request) {

        $tipoEntidad = $request->tipoEntidad;

        $request->validate([
            'email_medidor' => 'nullable|email:rfc,dns',
            'email_cliente' => 'nullable|email:rfc,dns',
            'rut' => ['required_without:customer_id', new validateRol, new UniqueRol($tipoEntidad)],
            'nombres' => 'required_without:customer_id',
            'apellido_paterno' => function ($attribute, $value, $fail) use ($request) {
                if (!$request->customer_id && !$request->check_empresa && empty($value)) {
                    $fail('El apellido Paterno es un campo requerido.');
                }
            },
            'apellido_materno' => function ($attribute, $value, $fail) use ($request) {
                if (!$request->customer_id && !$request->check_empresa && empty($value)) {
                    $fail('El apellido Materno es un campo requerido.');
                }
            },
            'direccion_cliente' => 'required_without:customer_id',
            'direccion_medidor' => 'required_without:meter_id',    
            'meter_id' => [new MeterWithPendingDocuments,new IsCurrentContract],

        ], [

            'rut.unique' => 'El rut se encuentra en uso',
            'rut.required' => 'El rut es un campo requerido',
            'email_medidor.email' => 'El correo electrónico debe tener un formato válido.',
            'email_cliente.email' => 'El correo electrónico debe tener un formato válido.',
            'nombres.required' => 'El nombre es un campo requerido',
            'apellido_paterno.required_without' => 'El apellido Paterno es un campo requerido',
            'apellido_materno.required_without' => 'El apellido Materno es un campo requerido',
            'direccion_cliente.required_without' => 'La dirección del cliente es un campo requerido',
            'direccion_medidor.required_without' => 'La dirección del medidor es un campo requerido',
        ]);

        DB::beginTransaction();
        try {
            // Crear cliente si es nuevo
            if ($request->filled('rut')) {
                $objCustomer = Customer::create($request->all());
                $condicion = ($request->check_empresa === 'on') ? 'EMPRESA' : 'PARTICULAR';
                $objCustomer->update(['condicion_cliente' => $condicion]);
            }

            // Crear medidor si es nuevo
            if ($request->filled('numero_medidor')) {
                $objMeter = Meter::create($request->all());
            }

            // Lógica de asociación cliente-medidor
            if (isset($objCustomer) && isset($objMeter)) {
              
                $objCustomer->meter()->attach($objMeter, [
                    'estado_contrato' => 1,
                    'fecha_incorporacion' =>$request->fecha_incorporacion
                ]);
            } elseif (isset($objCustomer) && $request->filled('meter_id')) {
                $contract=CustomerMeter::query()->where('meter_id', $request->filled('meter_id'))->orderBy('id','desc')->get();
                //dd($contract->first()->fecha_incorporacion);
              
                $objMeter = Meter::findOrFail($request->meter_id);
                $objCustomer->meter()->attach($objMeter, [
                    'estado_contrato' => 1,
                    'fecha_incorporacion' => $contract->first()->fecha_incorporacion
                ]);
            } elseif ($request->filled('customer_id') && isset($objMeter)) {
           
                $objCustomer = Customer::findOrFail($request->customer_id);
                // $objMeter->customer()->attach($objCustomer, [
                //     'estado_contrato' => 1,
                //     'fecha_incorporacion' => now()->toDateString()
                // ]);
                $objMeter->customer()->attach($objCustomer, [
                    'estado_contrato' => 'VIGENTE',
                    'fecha_incorporacion' => now()->toDateString()
                ]);
            } elseif ($request->filled(['customer_id', 'meter_id'])) {

                $contract=CustomerMeter::query()->where('meter_id',$request->filled('meter_id'))->orderBy('id','desc')->get();
                // dd($contract->first()->fecha_incorporacion);

                $objCustomer = Customer::findOrFail($request->customer_id);
                $objMeter = Meter::findOrFail($request->meter_id);
                // $objMeter->customer()->attach($objCustomer, [
                //     'estado_contrato' => 1,
                //     'fecha_incorporacion' => now()->toDateString()
                // ]);
                $objMeter->customer()->attach($objCustomer, [
                    'estado_contrato' => 'VIGENTE',
                    'fecha_incorporacion' => $contract->first()->fecha_incorporacion
                ]);
            }

            // Registrar lectura inicial ($request->filled(['customer_id', 'meter_id']))
            
            // if (isset($objMeter)) {
            //     ReadingController::inicio($objMeter->id);
            // }          

            if (!$request->filled(['meter_id']))
            {               
                ReadingController::inicio($objMeter->id);
            }

            $mensaje = 'Contrato N° ' . $objMeter->contract->first()->id . ' de ' . $objCustomer->fullName . ' fue ingresado exitosamente';

            DB::commit();

            if ($request->ajax()) {
                session()->flash('mensaje', $mensaje);
                return response()->json(['mensaje' => $mensaje]);
            }

            flash($mensaje)->success();
            return redirect()->route('contracts.index', 1);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error al guardar contrato: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            flash('ContractController: store - ' . $e->getMessage())->error();
            return redirect()->route('contracts.index', 1);
        }
    }

    public function edit(CustomerMeter $customerMeter) {

        return view('contracts.edit',compact('customerMeter'));
    }

    public function update(Request $request, CustomerMeter $customerMeter) {
        $request->validate([
            'email_medidor' => 'nullable|email:rfc,dns',
            'email_cliente' => 'nullable|email:rfc,dns',
            'rut' => 'required|cl_rut|unique:customers,rut,' . $customerMeter->customer_id,
            'nombres' => 'required',
            'apellido_paterno' => 'required_if:es_empresa,PARTICULAR',
            'apellido_materno' => 'required_if:es_empresa,PARTICULAR',
        ], [
            'rut.unique' => 'El rut se encuentra en uso',
            'rut.required' => 'El rut es un campo requerido',
            'email_medidor.email' => 'El correo electrónico del medidor debe tener un formato válido.',
            'email_cliente.email' => 'El correo electrónico del cliente debe tener un formato válido.',
            'nombres.required' => 'El nombre es un campo requerido',
            'apellido_paterno.required_if' => 'El apellido Paterno es un campo requerido',
            'apellido_materno.required_if' => 'El apellido Materno es un campo requerido',
        ]);

        DB::beginTransaction();
        try {
            $customerMeter->update($request->all());
            $customerMeter->customer->update($request->all());
            $customerMeter->meter->update($request->all());

            DB::commit();

            flash('Contrato N° ' . $customerMeter->id . ' de ' . $customerMeter->customer->fullName . ' fue actualizado correctamente')->success();
            return redirect()->route('contracts.edit', $customerMeter->id);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error en update(): ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            flash('ContractController: update - ' . $e->getMessage())->error();
            return redirect()->route('contracts.index');
        }
    }

    public function delete(Request $request, CustomerMeter $customerMeter) {
        DB::beginTransaction();
        try {
            $validacionSocio = CustomerMeter::where('customer_id', $customerMeter->customer_id)
                ->where('estado_contrato', 1)
                ->count();

            if ($validacionSocio === 1) {
                $customerMeter->customer->update(['tipo_cliente' => 'CLIENTE']);
                flash($customerMeter->customer->fullName . ' dejó de ser socio de SSR')->info();
            }

            $customerMeter->update(['estado_contrato' => 'TERMINADO']);

            DB::commit();

            if ($request->ajax()) {
                return response()->json(['mensaje' => 'Contrato TERMINADO']);
            }

            flash('Contrato Nº ' . $customerMeter->id . ' perteneciente a ' . $customerMeter->customer->fullName . ' fue eliminado exitosamente.')->success();
            return redirect()->route('contracts.index', 1);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error en delete(): ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            flash('ContractController: delete - ' . $e->getMessage())->error();
            return redirect()->route('contracts.index', 1);
        }
    }

    public function isCurrentContract($meter_id) {

        $isCurrentContract=CustomerMeter::where('meter_id',$meter_id)
            ->where('estado_contrato','VIGENTE')
            ->first();   
            
        $mensaje=($isCurrentContract->count() > 0)? true:false;
        $contract_id=($isCurrentContract->count() > 0)? $isCurrentContract->id:false;
  
        return response()->json(['mensaje'=>$mensaje,'contract_id'=> $contract_id,'meter_id'=> $meter_id]);
    }

    public function deleteCreateMV(Request $request, $contract_id) {

    try {
        $customerMeter = CustomerMeter::findOrFail($contract_id);
        $customerMeter->update(['estado_contrato' => 'TERMINADO']);

        // Reutilizar store() directamente
        return $this->store($request);

    } catch (\Exception $e) {
        DB::rollback();
        Log::error('Error en deleteCreateMV: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);
        flash('ContractController: store - ' . $e->getMessage())->error();
        return redirect()->route('contracts.index', 1);
    }
}

}
