<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Localitie extends Model
{

	public function commune() {
	return $this->belongsTo(Commune::class);
	}
}
