<?php

namespace App\Http\Requests\contract;


use Illuminate\Foundation\Http\FormRequest;


class EditContractRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        if ($this->condicion_cliente == 'EMPRESA') {

            return [
                    'rut' => 'required|unique:customers|cl_rut',
                    'nombres'=>'required',
                    'numero_medidor'=>'required',
                    'email_cliente'=>'email:rfc,dns'
            ];
        }else {

            return ['rut' => 'required|unique:customers|cl_rut',
                    'nombres'=>'required',
                    'apellido_paterno'=>'required',
                    'apellido_materno'=>'required',
                    'numero_medidor'=>'required',
                    'email_cliente'=>'email:rfc,dns'
            ];

        }
    }

    public function messages()
    {

        if ($this->condicion_cliente == 'EMPRESA') {
            return [
                'rut.cl_rut' => 'El rut es invalido',
                'rut.required' => 'RUT : es un campo requerido',
                'nombres.required' => 'Razon Social: es un campo requerido',
                'nombres.max' => 'El largo del nombre supera los 25 caracteres ',
                // 'apellido_paterno.required' => 'Apellido Paterno: es un campo requerido',
                // 'apellido_materno.required' => 'Apellido Materno: es un campo requerido',
                'direccion_cliente.required' => 'Direccion del cliente: es un campo requerido',
                'direccion_medidor.required' => 'Direccion del medidor: es un campo requerido',
                'giro.required' => 'Giro comercial: es un campo requerido',
                'email_cliente.email'=>'Email del cliente, debe ser valido',
                // 'email_medidor.email'=>'Email de facturacion, debe ser valido',
                // 'telefono_fijo.numeric'=>'Telefono fijo, Solo debe ingresar numeros',
                // 'telefono_movil.numeric'=>'Telefono movil, solo debe ingresar numeros',
                // 'telefono_fijo.between'=>'Telefono fijo,longitud del telefono es invalida',
                // 'telefono_movil.between'=>'Telefono movil, Longitud del telefono es invalida',
                'rol_propiedad.max'=>'rol_propiedad, tiene un maximo 15 caracteres',
                'numero_serie_medidor.max'=>'El numero de serie tiene un maximo 15 caracteres',
                ];

        }
        else{
            return [
                'rut.cl_rut' => 'El rut es invalido',
                'rut.required' => 'RUT : es un campo requerido',
                'nombres.required' => 'Nombres: es un campo requerido',
                'nombres.max' => 'El largo del nombre supera los 25 caracteres ',
                'apellido_paterno.required' => 'Apellido Paterno: es un campo requerido',
                'apellido_materno.required' => 'Apellido Materno: es un campo requerido',
                'direccion_cliente.required' => 'Direccion del cliente: es un campo requerido',
                'direccion_medidor.required' => 'Direccion del medidor: es un campo requerido',
                // 'giro.required' => 'Giro comercial: es un campo requerido',
                'email_cliente.email'=>'Email del cliente, debe ser valido',
                // 'email_medidor.email'=>'Email de facturacion, debe ser valido',
                // 'telefono_fijo.numeric'=>'Telefono fijo, Solo debe ingresar numeros',
                // 'telefono_movil.numeric'=>'Telefono movil, solo debe ingresar numeros',
                // 'telefono_fijo.between'=>'Telefono fijo,longitud del telefono es invalida',
                // 'telefono_movil.between'=>'Telefono movil, Longitud del telefono es invalida',
                'rol_propiedad.max'=>'rol_propiedad, tiene un maximo 15 caracteres',
                'numero_serie_medidor.max'=>'El numero de serie tiene un maximo 15 caracteres',
                ];
        }
    }

}
