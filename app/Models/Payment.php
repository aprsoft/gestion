<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
	protected $guarded=['id'];

   	public function documents()
	{
		return $this->belongsToMany(Document::class)
		->withPivot('estado_abono','id','abono')
		->wherePivot('estado_abono',1)
		->withTimestamps();
	}

	public function documentPayments()
	{
		return $this->hasMany(DocumentPayment::class);
	}

	public function typefolio()
	{
		return $this->belongsTo(Typefolio::class);
	}

	public function customer()
	{
		return $this->belongsTo(Customer::class);
	}

	public function waytopay()
	{
		return $this->belongsTo(Waytopay::class);
	}
	public function paymentstate()
	{
		return $this->belongsTo(Paymentstate::class);
	}
}
