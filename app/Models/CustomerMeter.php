<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CustomerMeter extends Pivot
{

	protected $guarded=['id'];
	protected $with = ['meter','customer'];

    public function scopeVigentes($query)
    {
      // dd($query->first()->contract);
      return $query->where('estado_contrato','VIGENTES')->get();
      // return $query->wherehas('estado',1)->get();
      // $query->whereHas('contract', function ($q) {
      //     $q->where('estado','VIGENTE');
      //    })->where('estado','ACTIVO')->get();
    }


	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	public function meter()
	{
		return $this->belongsTo(Meter::class);
	}

	public function contractdetails()
	{
		return $this->HasMany(Contractdetail::class,'customermeter_id')
		->orderBy('id','desc');
	}

	public function customermeterstate() {
		return $this->BelongsTo(Customermeterstate::class);
	}

	public function scopeContractStatus($query,$contractStatus)
	{
		// return $query->where('customermeterstate_id',$contractStatus)->get();
		$contractStatus=($contractStatus==1)?[1,6]:[2,3,4,5];

		return $query->whereIn('estado_contrato',$contractStatus)->get();
	}

	public function scopeNoVigentes($query)
	{
		return $query->where('estado_contrato',2)->get();
	}


	// public function scopeListadoContratosPorTipo($query,$tipo) {

	// // return $query->join('customers','customers.id','=','customer_meter.customer_id')->where('customermeterstate_id',$tipo);
	//    $query=ListadoContratosPorTipo($tipo);

	// 	return $query;

	// }
}
