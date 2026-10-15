<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Rules\UniqueRol;
use App\Rules\validateRol;

class SupplierController extends Controller
{

    public function index(Request $request) { 

         if ($request->ajax()) {

            $suppliers=Supplier::all();

            return DataTables()->of($suppliers)

                ->editColumn('id', function($suppliers) {
                    return $suppliers->id;

                })  

                ->editColumn('rut', function($suppliers) {
                    return $suppliers->rol;

                })             

                ->editColumn('proveedor', function($suppliers) {
                     
                    return is_null($suppliers->fullName)?'NO DEFINIDO': $suppliers->fullName;

                })

                ->addColumn('action',function($suppliers) {

                    $supplier_id=$suppliers->id;               

                    return view('suppliers.action',compact('supplier_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }
        
        return view('suppliers.index');

    }

    public function show(Supplier $supplier) {  

        return view('suppliers.show',compact('supplier'));

    }

    public function create() {  
  
        return view('suppliers.create');

    }

    public function edit(Supplier $supplier) {  

        return view('suppliers.edit',compact('supplier'));

    }    

    public function store(Request $request) {   

        $tipo_entidad=$request->tipo_entidad;

        $request->validate(
            [                   
                'rut'=> ['required',new validateRol,new UniqueRol($tipo_entidad)],
                'nombres'=> 'required',
                'apellido_paterno'=> 'required_without:check_empresa',
                'apellido_materno'=> 'required_without:check_empresa',
                'direccion_proveedor'=> 'required',
                'email_proveedor'=> 'nullable|email:rfc,dns',
            ],
            [   
                'rut.required'=>'El rut es un campo requerido',
                'email_proveedor.email' => 'El correo electrónico debe tener un formato válido.',
                'nombres.required'=> 'El nombre es un campo requerido',
                'apellido_paterno.required_without'=> 'El apellido Paterno es un campo requerido',
                'apellido_materno.required_without'=> 'El apellido Materno es un campo requerido',
                'direccion_proveedor.required'=> 'La direccion del proveedor es un campo requerido',

        ]);

        try{  
  
      

            $supplier=Supplier::create([

                'rut'=>$request->rut,
                'giro_proveedor'=>$request->giro_proveedor,          
                'nombres'=>$request->nombres, 
                'apellido_paterno'=>$request->apellido_paterno, 
                'apellido_materno'=>$request->apellido_materno, 
                'direccion_proveedor'=>$request->direccion_proveedor,
                'telefono_fijo'=>$request->telefono_fijo, 
                'telefono_movil'=>$request->telefono_movil,         
                'email_proveedor'=>$request->email_proveedor,
                // 'comuna'=>$request->comuna,

            ]);

        

            flash('PROVEEDOR :  ' .$supplier->fullName.' creado correctamente')->important(); 
            return redirect()->route('suppliers.index');

          } catch (\exception $e) {
           flash($e->getMessage());
           return redirect()->route('suppliers.create');
        }

        

    }

    public function update(Supplier $supplier) {  

        return view('suppliers.index');

    }
}
