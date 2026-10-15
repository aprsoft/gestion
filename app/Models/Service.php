<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{

	protected $guarded=['id'];

	//---------- Relaciones --------7/

	public function details(){
	    return $this->hasMany(Detail::class);
	}

	public function taxe(){
	    return $this->belongsTo(Taxe::class);
	}

	public function scopeFixedCharge(){
	    return 	Service::where('id',1)->get();
	}
}
