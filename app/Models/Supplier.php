<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Freshwork\ChileanBundle\Rut;

class Supplier extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];


    //------------------ Accesor/Mutator --------------------//

	public function getFullNameAttribute() {
		return $this->nombres.' '. $this->apellido_paterno.' '. $this->apellido_materno;
	}

	public function getRolAttribute(){
        return Rut::parse($this->rut)->format();
    }

	public function setRutAttribute($value){
        $this->attributes['rut'] = Rut::parse($value)->format(Rut::FORMAT_WITH_DASH);
		// Rut::parse('12.345.678-5')->normalize(); //return '123456785'
    }
}
