<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    public $document;

    public function __construct(Document $document){
        $this->document=$document;
    }

    public function build(){

        //  dd('flat:documentMail');
        // (!file_exists('/pdf'))?mkdir('/home', 0777):true;
        $document=$this->document;

        $pdfViewPath='prints/document/invoice';
        $rutaGuardado='/home/aprsoftc/pdf';
        $nombreArchivo='/Medidor_'.$document->meter->numero_medidor.'_'.date('Y-m-d').'.pdf';

        $rutaPdf=$rutaGuardado.$nombreArchivo;
        $pdf=PDF::loadview($pdfViewPath,compact('document'));
        $output = $pdf->output();
        file_put_contents($rutaGuardado.$nombreArchivo,$output);
        chmod($rutaPdf,0777);


        return $this->view('mails/documentMail',compact('document'))
            ->subject($document->typedocument->name.': Folio Nº '.$document->folio.' Comite de agua potable La Hacienda')
            ->attach($rutaPdf);
    }
}


