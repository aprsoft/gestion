<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contractdetail extends Model
{
    protected $guarded=['id'];

	public function contract() {

		return $this->belongsTo(CustomerMeter::class,'customermeter_id');
	}
}
