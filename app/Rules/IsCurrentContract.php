<?php

namespace App\Rules;

use App\Models\CustomerMeter;
use Illuminate\Contracts\Validation\Rule;

class IsCurrentContract implements Rule
{
    private $contract;

    public function __construct()
    {
        //
    }

  
    public function passes($attribute, $value)
    {
        $this->contract=CustomerMeter::where('meter_id',$value)
            ->where('estado_contrato','VIGENTE')
            ->get();
        
        return ($this->contract->isEmpty())?true:false;   
            
       
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Existe un contrato vigente N° '.$this->contract->first()->id.', debe terminar el contrato para poder ingresar uno nuevo. <a href="'.route("contracts.edit",$this->contract->first()->id).'" class="m-4 btn btn-danger">Terminar Contrato</a>';
    }
}
