<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{

	  protected $guarded=['id'];
   	public function documents() 
   	{
		return $this->hasMany(Document::class);
	}

//------------------------------------------------------------------------------------//
	public function getFullName()
	{
		return $this->attributes['nombres'].' '. $this->attributes['apellido_paterno']
				.' '.$this->attributes['apellido_materno'];
	}

}
