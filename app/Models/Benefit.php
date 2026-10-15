<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Benefit extends Model
{
  protected $guarded=['id'];

  public function meter() {

   return $this->belongsTo(Meter::class);
  }

  public function subsidytypes() {

   return $this->belongsTo(Subsidytype::class);
  }

  public function scopeActivo(Builder $query): void {
        $query->where('benefitstate_id', 1);
  }

  public function discountMonthsSubsidy() {

    if ($this->saldo_meses > 1)
    {
      $this->saldo_meses= $this->saldo_meses-1;
      $this->save();
      return true;
    }
    elseif ($this->saldo_meses = 1)
    {
      $this->saldo_meses= $this->saldo_meses-1;
      $this->benefitstate_id=2;
      // $this->state=2;
      $this->save();
      return true;
    }
    elseif ($this->saldo_meses <=0)
    {
      return false;
    }
  }
}
