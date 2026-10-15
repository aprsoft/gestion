<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Readingstatu extends Model
{
    public function readings(){

    	return $this->hasMany(Reading::class);
    }
}
