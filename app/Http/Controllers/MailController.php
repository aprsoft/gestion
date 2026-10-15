<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\DocumentMail as documentEmail;
use App\Mail\PaymentMail as paymentEmail;
use App\Models\Document;
use App\Models\Payment;

class MailController extends Controller
{
    public function mailDocument(Document $document){

    	if(is_null($document->meter->email_medidor)){

    		flash('Ingrese el correo al contrato y reenvie el documento tributario');
			return redirect()->route('contracts.edit',$document->meter->contract->id);
    	}
    	else{

			Mail::to($document->meter->email_medidor)->send(new documentEmail($document));
			flash('El Correo con destino a '.$document->customer->fullName. ' fue enviado exitosamente');
			return redirect()->route('documents.show',$document->id);
    	}
	}

	public function mailPayment(Payment $payment){

        if(is_null($payment->documents[0]->meter->email_medidor)){

            flash('Ingrese el correo al contrato y reenvie el comprobante');
            return redirect()->route('contracts.edit',$payment->customer->meters[0]->pivot->id);
        }
        else{

            Mail::to($payment->documents[0]->meter->email_medidor)->send(new paymentEmail($payment));
            flash('El Correo con destino a '.$payment->documents[0]->customer->fullName.' fue enviado exitosamente');
            return redirect()->route('payments.show',$payment->id);
        }
	}
}



