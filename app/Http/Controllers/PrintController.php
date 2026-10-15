<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Agreement;
use App\Models\Meter;
use App\Models\CustomerMeter;
use App\Models\Reading;
use App\Models\Payment;
use App\Models\Service;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\DB;
// use PDF;
use Barryvdh\DomPDF\Facade\Pdf;
use Spatie\Browsershot\Browsershot;

class PrintController extends Controller
{

   

    public function documentTax(Document $document) {

        // $consumos=$document->meter->grafico();

        $consumos = \App\Models\Reading::where('meter_id', $document->meter_id)
            ->orderBy('fecha', 'desc')
            ->take(12)
            ->get()
            ->reverse();       

        $pdf=PDF::loadview('prints.document.invoice',compact('document','consumos'));
        return $pdf->stream("Boleta_exenta_".$document->folio.".pdf", array("Attachment" => false));
    }

    public function voucherPayment(Payment $payment) {

        $pdf=PDF::loadview('prints.payment.voucher',compact('payment'));
        return $pdf->stream("Comprobante_Pago".$payment->id.".pdf", array("Attachment" => false));
    }

    // public function autoPrint_voucher($id)
    // {
    //     $payment = Payment::findOrFail($id);
    //     return view('prints.payment.auto_print', compact('payment'));
    // }

    public function documentPayment(Payment $payment) {
        $pdf=PDF::loadview('prints.payment.document',compact('payment'));
        return $pdf->stream("Comprobante_Pago".$payment->id.".pdf", array("Attachment" => false));
    }

    public function certificadoDotacion(CustomerMeter $customerMeter) {

        $pdf=PDF::loadview('contracts.certificados.certificadoDotacion',compact('customerMeter'));
        return $pdf->stream("certificado_dotacion_".$customerMeter->customer->fullName.".pdf", array("Attachment" => false));

    }

    public function certificadoAntiguedad(CustomerMeter $customerMeter) {

        $pdf=PDF::loadview('contracts.certificados.certificadoAntiguedad',compact('customerMeter'));
        return $pdf->stream("certificado_antiguedad_".$customerMeter->customer->fullName.".pdf", array("Attachment" => false));

    }

    public function cashReport($fecha){
        if($fecha > date("Y-m-d")){
            flash('La fecha no puede ser mayor a la fecha actual');
            return redirect()->route('cashReport',['fecha'=>date('Y-m-d')] );
        }
        else{
            $totalEfectivo=ingresoTotal([1],$fecha);
            $totalTransferencia=ingresoTotal([2],$fecha);
            $totalCheque=ingresoTotal([4],$fecha);
            $totalDeposito=ingresoTotal([5],$fecha);
            $totalTarjetas=ingresoTotal([6],$fecha);
            $total=ingresoTotal([1,2,4,5,6],$fecha);

            $egresos=egresos($fecha);
            $egresos=(isset($egresos->first()->total))?$egresos->first()->total:0;

            $payments=Payment::where('paymentstate_id',1)->where('fecha',$fecha)->get();
            $pdf=PDF::loadview('reports.cash.reportCashPrint',compact('payments','fecha','totalEfectivo','totalTransferencia','totalCheque','totalDeposito','totalTarjetas','total','egresos'));


            return $pdf->stream('reporte_de_caja.pdf', array("Attachment" => false));
        }
    }
}











