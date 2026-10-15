<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Metertype extends Model
{
    public function meters() {
	return $this->hasMany(Meter::class);
	}
}
