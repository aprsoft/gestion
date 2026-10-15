<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Caf extends Model {
    public  function currentFolio() {

    	return $this->actual;
    }

      public function currentSaldo() {

    	return $this->saldo;
    }

    public function scopeCurrentCaf($query,$typefolio_id) {
    	return $query->where('state',1)->where('typefolio_id',$typefolio_id)->get();        
	}

	 public function scopeBalanceCaf($query,$typefolio_id) {
    	return $query->where('state',1)->where('typefolio_id',$typefolio_id)->select(DB::raw('(cafs.termino +1 )-cafs.actual'))->get();        
	}
}
