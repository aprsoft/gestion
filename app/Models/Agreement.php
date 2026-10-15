<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agreement extends Model {
  
	   public function meter() {
		
	  return $this->belongsTo(Meter::class);

	}

       public function documents() {
    
    return $this->hasMany(Document::class);

  }

  public function changeState($state) {

    $this->state=$state;
    $this->save();
    return true;
  }
    
    public function discountMonthsAgreements() {    
       
      if ($this->saldo_cuotas > 1) {
      	 

		$valor_cuota=$this->monto/$this->cuotas;
		$this->saldo=$this->saldo-$valor_cuota;
        $this->saldo_cuotas= $this->saldo_cuotas-1;	
        $this->save();        
        return true;
      }
      elseif ($this->saldo_cuotas = 1) {
        
        $this->saldo_cuotas= $this->saldo_cuotas-1;
        $this->saldo=0;
        $this->state=2;
        $this->save();
        return true;
      }
      elseif ($this->saldo_cuotas <=0) {
        return false;
      } 
    }

    
}
