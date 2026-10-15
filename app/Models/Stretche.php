<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stretche extends Model
{
    public function details() {
		return $this->hasMany(Detail::class);
	}

	 public function taxe() 	{
		return $this->belongsTo(Taxe::class);
	}
}
