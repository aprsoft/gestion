<?php

namespace App\Http\Requests\contract;

use App\Models\CustomerMeter;
use App\Rules\validateContract;



use Illuminate\Foundation\Http\FormRequest;



class CreateContractRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules() {
        DD($this->condicion_cliente);
        //CN-MN
        if (!isset($this->customer_id) && !isset($this->meter_id)) {

            if ((int)$this->condicion_cliente == 'EMPRESA') {
                return [
                        'rut'=>['required','unique:customers','cl_rut'],
                        'nombres'=>['required','max:25'],
                        'giro'=>'required|max:15',
                        'direccion_cliente'=>['required','max:30'],
                        'direccion_medidor'=>['required','max:30'],
                        'email_cliente'=>'email:rfc,dns|nullable',
                        // 'telefono_fijo'=>['numeric'],
                        // 'telefono_movil'=>['numeric'],
                        'rol_propiedad'=>['max:15'],
                        'numero_serie_medidor'=>['max:15'],
                        ];

            }else {
                return [
                        'rut'=>['required','unique:customers','cl_rut'],
                        'nombres'=>['required','max:25'],
                        'apellido_paterno'=>['required','max:25'],
                        'apellido_materno'=>['required','max:25'],
                        'direccion_cliente'=>['required','max:30'],
                        'direccion_medidor'=>['required','max:30'],
                        'email_cliente'=>'email:rfc,dns|nullable',
                        'email_medidor'=>'email:rfc,dns|nullable',
                        // 'telefono_fijo'=>['numeric'],
                        // 'telefono_movil'=>['numeric'],
                        'rol_propiedad'=>['max:15'],
                        'numero_serie_medidor'=>['max:15'],
                        ];

            }

        }
        //CV-MN
        if (isset($this->customer_id) && !isset($this->meter_id) ) {
            return ['direccion_medidor'=>['required','max:30'],
                    // 'telefono_fijo'=>['numeric'],
                    // 'telefono_movil'=>['numeric'],
                    'rol_propiedad'=>['max:15'],
                    'numero_serie_medidor'=>['max:15'],
                    ];

        }
        // CN-MV
        if (!isset($this->customer_id) && isset($this->meter_id) ) {
            if ($this->customercondition_id === "1") {
                return [
                        'rut'=>['required','cl_rut'],
                        'nombres'=>['required','max:25'],
                        'giro'=>['max:15'],
                        'direccion_cliente'=>['required','max:30'],


                        // 'telefono_fijo'=>['numeric'],
                        // 'telefono_movil'=>['numeric'],

                        ];

            }else {
                return [
                        'rut'=>['required','cl_rut'],
                        'nombres'=>['required','max:25'],
                        'apellido_paterno'=>['required','max:25'],
                        'apellido_materno'=>['required','max:25'],
                        'direccion_cliente'=>['required','max:30'],
                        // 'telefono_fijo'=>['numeric'],
                        // 'telefono_movil'=>['numeric'],

                        ];
            }

        }
        // CV-MV
        if (isset($this->customer_id) && isset($this->meter_id) ) {

         return ['meter_id'=>new validateContract];
        }
    }


    public function messages()
    {
DD($this->condicion_cliente);
        if ($this->condicion_cliente == 'EMPRESA') {
            return [
                'rut.cl_rut' => 'El R.U.T es invalido',
                'rut.unique' => 'El R.U.T ya se encuentra registrado',
                'rut.required' => 'R.U.T : es un campo requerido',
                'nombres.required' => 'Razon Social: es un campo requerido',
                'nombres.max' => 'El largo del nombre supera los 25 caracteres ',
                'apellido_paterno.required' => 'Apellido Paterno: es un campo requerido',
                'apellido_materno.required' => 'Apellido Materno: es un campo requerido',
                'direccion_cliente.required' => 'Direccion del cliente: es un campo requerido',
                'direccion_medidor.required' => 'Direccion del medidor: es un campo requerido',
                'giro.required' => 'Giro comercial: es un campo requerido',
                'email_cliente.email'=>'Email del cliente, debe ser valido',
                'email_medidor.email'=>'Email de facturacion, debe ser valido',
                'telefono_fijo.numeric'=>'Telefono fijo, Solo debe ingresar numeros',
                'telefono_movil.numeric'=>'Telefono movil, solo debe ingresar numeros',
                'telefono_fijo.between'=>'Telefono fijo,longitud del telefono es invalida',
                'telefono_movil.between'=>'Telefono movil, Longitud del telefono es invalida',
                'rol_propiedad.max'=>'rol_propiedad, tiene un maximo 15 caracteres',
                'numero_serie_medidor.max'=>'El numero de serie tiene un maximo 15 caracteres',
                ];

        }
        else{
            return [
                'rut.cl_rut' => 'El R.U.N es invalido',
                'rut.unique' => 'El R.U.N ya se encuentra registrado',
                'rut.required' => 'R.U.N : es un campo requerido',
                'nombres.required' => 'Nombres: es un campo requerido',
                'nombres.max' => 'El largo del nombre supera los 25 caracteres ',
                'apellido_paterno.required' => 'Apellido Paterno: es un campo requerido',
                'apellido_materno.required' => 'Apellido Materno: es un campo requerido',
                'direccion_cliente.required' => 'Direccion del cliente: es un campo requerido',
                'direccion_medidor.required' => 'Direccion del medidor: es un campo requerido',
                'giro.required' => 'Giro comercial: es un campo requerido',
                'email_cliente.email'=>'Email del cliente, debe ser valido',
                'email_medidor.email'=>'Email de facturacion, debe ser valido',
                'telefono_fijo.numeric'=>'Telefono fijo, Solo debe ingresar numeros',
                'telefono_movil.numeric'=>'Telefono movil, solo debe ingresar numeros',
                'telefono_fijo.between'=>'Telefono fijo,longitud del telefono es invalida',
                'telefono_movil.between'=>'Telefono movil, Longitud del telefono es invalida',
                'rol_propiedad.max'=>'rol_propiedad, tiene un maximo 15 caracteres',
                'numero_serie_medidor.max'=>'El numero de serie tiene un maximo 15 caracteres',
                ];
        }
    }

}
