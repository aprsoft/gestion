<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;


class PaymentMail extends Mailable
{
    use Queueable, SerializesModels;

        public $payment;

        public function __construct(Payment $payment){

            $this->payment=$payment;
        }

        public function build(){

        if (isset($this->payment)) {

            $payment=$this->payment;
            $rutaGuardado='/home/aprsoftc/pdf';
            // $baseDir='comprobante_numero_'.$this->pago->id.'_'.date('Y').'/';
            $nombreArchivo='Comprobante_'.$payment->id.'.pdf';
            $pdfViewPath='prints/payment/document';

            $rutaPdf=$rutaGuardado.$nombreArchivo;
            $pdf=PDF::loadview($pdfViewPath,compact('payment'));
            $output = $pdf->output();
            file_put_contents($rutaGuardado.$nombreArchivo,$output);
            chmod($rutaPdf, 0777);

            return $this->view('mails/paymentMail',compact('payment'))
            ->subject('Comprobante de pago Nº '.$payment->id.':'.$payment->customer->fullName)
            ->attach($rutaPdf);
        }
        else {
            return false;
        }
    }
}


