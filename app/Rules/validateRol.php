<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Freshwork\ChileanBundle\Rut;

class validateRol implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
   

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     * 
     *     (Rut::parse('11.111.111-1')->validate())?true:false
     */
    public function passes($attribute, $value)
    {      
       return Rut::parse($value)->validate();
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'El Rol ingresado no es correcto.';
    }
}
