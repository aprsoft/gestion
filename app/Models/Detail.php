<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Detail extends Model {

	protected $guarded=['id'];

	public function document() {

		return $this->belongsTo(Document::class);
	}

	public function service() {

		return $this->belongsTo(Service::class);
	}

	public function stretche() {

		return $this->belongsTo(Stretche::class);
	}

	public function detailcontracts() {

		return $this->hasMany(Detailcontract::class);
	}

}
