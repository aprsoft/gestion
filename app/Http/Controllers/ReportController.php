<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function cashReport($fecha=null) {

         $fecha=(is_null($fecha))?date('Y-m-d'):$fecha;
// dd($fecha >= date("Y-m-d"));
        if ($fecha > date("Y-m-d")) {

            // flash('La fecha no puede ser mayor a la fecha actual');
            return redirect()->route('cashReport',['fecha'=>date('Y-m-d')] );
        }
        else {
                $totalEfectivo=self::ingresoTotal([1],$fecha);
                $totalTransferencia=self::ingresoTotal([2],$fecha);
                $totalCheque=self::ingresoTotal([4],$fecha);
                $totalDeposito=self::ingresoTotal([5],$fecha);
                $totalTarjetas=self::ingresoTotal([6],$fecha);
                $total=self::ingresoTotal([1,2,4,5,6],$fecha);

                // $egresos=egresos($fecha);
                // $egresos_efectivo=egresos_efectivo($fecha);
                // $egresos_transferencia=egresos_transferencia($fecha);
                // $egresos_cheque=egresos_cheque($fecha);
                $egresos=0;
                $egresos_efectivo=0;
                $egresos_transferencia=0;
                $egresos_cheque=0;

                if (isset($egresos[0]->total)) {
                    $egresos=$egresos[0]->total;
                }
                else {
                    $egresos=0;
                }

                if (isset($egresos_efectivo[0]->total)) {
                    $egresos_efectivo=$egresos_efectivo[0]->total;
                }
                else {
                    $egresos_efectivo=0;
                }

                if (isset($egresos_transferencia[0]->total)) {
                    $egresos_transferencia=$egresos_transferencia[0]->total;
                }
                else {
                    $egresos_transferencia=0;
                }

                if (isset($egresos_cheque[0]->total)) {
                    $egresos_cheque=$egresos_cheque[0]->total;
                }
                else {
                    $egresos_cheque=0;
                }


                $payments=Payment::where('estado_pago',1)->where('fecha',$fecha)->get();


                return view('reports.cash.cashReport',compact('payments','fecha','totalEfectivo','totalTransferencia','totalCheque','totalDeposito','totalTarjetas','total','egresos','egresos_efectivo','egresos_transferencia','egresos_cheque'));
        }
    }


    public static function ingresoTotal($formaPago,$fecha) {



        $cadena=(int)implode(',',$formaPago);




		$sql="select ifnull(sum(payments.monto),0) as total from payments where payments.estado_pago=1 and payments.customer_id is not null  and payments.forma_pago in (".$cadena. ") and payments.fecha ='".$fecha."'";

	    return Payment::where('estado_pago',1)
        ->whereNotNull('customer_id')
        ->where('forma_pago',[$cadena])
        ->where('fecha',$fecha)
        // ->sum('monto');
         ->sum(db::raw('payments.monto-payments.descuento'));


    }


}





