<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\CustomerMeter;
use App\Models\Meter;

class CustomerController extends Controller
{

    public function index(Request $request) {
        if ($request->ajax()) {

            $customers=Customer::get();

            return DataTables()->of($customers)
                ->editColumn('id', function($customers) {
                    return (string)$customers->id;
                })
                ->editColumn('rut', function($customers) {
                    return $customers->rol;
                })
                ->editColumn('cliente', function($customers) {
                    return $customers->full_name;
                })
                ->editColumn('tipo', function($customers) {
                    return  $customers->tipo_cliente;
                })

                ->addColumn('action',function($customers) {
                    $customer_id=$customers->id;
                    return view('customers.action',compact('customer_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('customers.index');
    }

    public function indexCustomersPayment(Request $request)
    {
        if ($request->ajax()) {

            $contracts=CustomerMeter::where('estado_contrato',1)->get();

            return DataTables()->of($contracts)

                ->editColumn('rut', function($contracts) {
                    return $contracts->customer->first()->rol;

                })

                // ->editColumn('numero_medidor', function($contracts) {

                //     return (string)$contracts->meter->numero_medidor;
                // })

                ->editColumn('cliente', function($contracts) {
                     //return $contracts->customer->first()->fullName;
                     return is_null($contracts->customer)?'NO DEFINIDO': $contracts->customer->fullName;

                })

                ->addColumn('action',function($contracts) {

                    $customer_id=$contracts->customer->id;
                    //$customer_id=1;

                    return view('payments.customers.action',compact('customer_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('payments.customers.index');
    }
}
