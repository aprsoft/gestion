<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaidController extends Controller
{
    public function index(Request $request) {

        if ($request->ajax()){

            $paids=Payment::where('estado_pago','VIGENTE')->get();

            return DataTables()->of($paids)
                ->editColumn('id', function($paids) {
                    return $paids->id;
                })
                ->editColumn('cliente', function($paids) {
                    return (is_null($paids->customer))?'NO INDENTIFICADO':$paids->customer->fullName;
                })
                ->editColumn('forma_pago', function($paids) {
                    return $paids->forma_pago;
                })
                ->editColumn('fecha', function($paids) {
                    return $paids->fecha;
                })
                ->editColumn('monto', function($paids) {
                    return  $paids->monto;
                })

                ->addColumn('action',function($paids) {
                    $payment_id=$paids->id;
                    return view('paids.action',compact('payment_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('paids.index');
    }

    public function indexDay(Request $request,$fecha) {

        if ($request->ajax()){

            $paids=Payment::where('estado_pago','VIGENTE')->where('fecha',$fecha)->get();

            return DataTables()->of($paids)
                ->editColumn('id', function($paids) {
                    return (string)$paids->id;
                })
                ->editColumn('cliente', function($paids) {
                    return (is_null($paids->customer))?'NO INDENTIFICADO':$paids->customer->fullName;
                })
                ->editColumn('forma_pago', function($paids) {
                    return $paids->forma_pago;
                })
                ->editColumn('fecha', function($paids) {
                    return $paids->fecha;
                })
                ->editColumn('monto', function($paids) {
                    return  $paids->monto;
                })

                ->addColumn('action',function($paids) {
                    $payment_id=$paids->id;
                    return view('paids.action',compact('payment_id'));
                })
                ->rawColumns(['action'])
                ->toJson();
                // ->rawColumns(['actions'])
                // ->make(true);
        }

        return view('paids.index');
    }

    public function show(Payment $payment) {
//    dd($payment);
		return view('paids.show',compact('payment'));
	}
}
