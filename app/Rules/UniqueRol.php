<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Freshwork\ChileanBundle\Rut;
use App\Models\Customer;
use App\Models\Supplier;

class UniqueRol implements Rule
{
    protected string $tipoEntidad;

    public function __construct(string $tipoEntidad)
    {
       
        $this->tipoEntidad = strtoupper($tipoEntidad);
    }

    public function passes($attribute, $value): bool
    {
        $rut = Rut::parse($value)->format(Rut::FORMAT_WITH_DASH);

        $model = match ($this->tipoEntidad) {
            'CUSTOMER' => Customer::class,
            'SUPPLIER' => Supplier::class,
            default => null,
        };

        if (is_null($model)) {
            return false;
        }

        return !$model::where('rut', $rut)->exists();
    }

    public function message(): string
{
    return match ($this->tipoEntidad) {
        'CUSTOMER' => 'El R.U.N ingresado ya está registrado como cliente.',
        'SUPPLIER' => 'El R.U.T ingresado ya está registrado como proveedor.',
        default => 'Entida no reconocida, contacte al administrador del sistema',
    };
}
}
