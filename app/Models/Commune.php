<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
     public function localities() {
	return $this->hasMany(Localitie::class);
	}

	 public function commune() {
	return $this->belongsTo(Commune::class);
	}
}
