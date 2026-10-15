<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customermeterstate extends Model
{
  	public function customermeters() {
	return $this->hasMany(Customermeter::class);
	}


}
