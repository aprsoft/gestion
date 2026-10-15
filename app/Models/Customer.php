<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Freshwork\ChileanBundle\Rut;


class Customer extends Model
{
	protected $guarded = ['id'];
	// protected $with = ['meter'];

//------------------ Relaciones --------------------//

	public function meter() {

		return $this->belongsToMany(Meter::class)
			->withPivot('id','estado_contrato')
			->wherePivot('estado_contrato',1)
			->withTimestamps();
    }

	public function meters() {
		return $this->belongsToMany(Meter::class)
			->withPivot('id','estado_contrato')
			->wherePivot('estado_contrato',1)
			->withTimestamps();
    }

	public function documents() {
        return $this->hasMany(Document::class)
            ->where('estado_documento',1);
    }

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

//------------------ Scope -----------------------------//

    public function datos(){
        // crear codigo eloquent para facturacion con otra razon social
        return $this->hasMany(Addresse::class)
            ->where('state',1)
            ->where('meter_id',null)->first();
    }

    public function scopeActive($query){
            return $query->meter;
    }


	 // public function metersPivotVigente()
		// {
		// 	return $this->belongsToMany(Meter::class)
		// 		->withPivot('id','customermeterstate_id')
		// 		->wherePivotIn('customermeterstate_id',[1,6])
		// 		//->wherePivot('customermeterstate_id',6)
		// 		->withTimestamps();
		// }

		// public function documentos_impagos()
		// {
		// 	return $this->hasMany(Document::class)
		// 		->whereIn('documentstatu_id',[2,3,5])
		// 		->where('documentstate_id',1);
		// }



		// public function addresses()
		// {
		// 	return $this->hasMany(Addresse::class);
		// }

		// public function addressesCustomer()
		// {
		// 	// crear codigo eloquent para facturacion con otra razon social
		// 	return $this->hasMany(Addresse::class)
		// 		->whereNull('meter_id')
		// 		->where('state',1);
		// }



		// public function hasMeter()
		// {
		// 	return ($this->metersPivotVigente()->count() > 0)?true:false;
		// }



		// public function datos()
		// {
		// 	// crear codigo eloquent para facturacion con otra razon social
		// 	return $this->hasMany(Addresse::class)
		// 		->where('state',1)
		// 		->where('meter_id',null)->first();
		// }

		// public function scopeClientes($query,$tipo)
		// {
		// 	return $query->where('customertype_id',$tipo);
		// }

		// public function latePaymentByCustomer()
		// {
		// 	return (empty(latePaymentByCustomerQuery($this->id)))?0:latePaymentByCustomerQuery($this->id)[0]->deudaTotal;
		// }
}
