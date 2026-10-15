<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Barcode extends Model
{
    protected $connection ='aprsoftc_timbres';
    protected $table='barcodes';
    protected $guarded=['id'];

}
