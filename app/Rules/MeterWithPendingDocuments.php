<?php

namespace App\Rules;

use App\Models\Document;
use Illuminate\Contracts\Validation\Rule;

class MeterWithPendingDocuments implements Rule
{    

    public function __construct()
    {
        //
    }

    
    public function passes($attribute, $value)
    {
       
        return (Document::where('meter_id',$value)
            ->where('estado_documento','VIGENTE')
            ->whereIn('condicion_documento',['PENDIENTE','MOROSO'])
            ->exists())?false:true;
    }
    
    public function message()
    {
        return 'El medidor tiene documentos pendiente. No se puede realizar el cambio de titular, sin regularizar esta situacion';
    }
}
