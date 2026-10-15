<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Addresse extends Model
{

	protected $guarded=['id'];


      public function region() {
		
	  return $this->belongsTo(Region::class);

	}
	   public function province() {
		
	  return $this->belongsTo(Province::class);

	}
	   public function commune() {
		
	  return $this->belongsTo(Commune::class);

	}
	   public function localitie() {
		
	  return $this->belongsTo(Localitie::class);

	}

	 public function typefolio() 	{
		return $this->belongsTo(Typefolio::class);
	}

	public function direccionMedidor() 	{
		return 'test';
	}
}
