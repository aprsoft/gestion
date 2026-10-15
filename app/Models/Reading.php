<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Reading extends Model {

	protected $guarded=['id'];

	//--------- Relaciones ------------------//

		public function document() {

			return $this->hasOne(Document::class);
		}

		public function readingstatu() {

			return $this->belongsTo(Readingstatu::class);
		}

		public function meter() {

			return $this->belongsTo(Meter::class);
		}

	//----------- Funciones ---------- //

		public function isProcessed() {

			return $this->readingstatu_id==2;
		}

		public function isValidate() {

			return $this->validate=='VALIDADA';
		}

		public  function  changeState($readingstate_id) {
		    DB::beginTransaction();
		    try {

				$this->readingstate_id=$readingstate_id;
				$this->save();
				DB::commit();
		    	return true;
		    }
			catch(\Exception $e) {
				DB::rollback();
				return false;
		    }
		}

		public  function  changeStatusPenultimateReading($readingstatu_id) {


		    DB::beginTransaction();
		    try {

		    	$reading=Meter::find($this->meter_id)->objBeforeLastReadingMeter();
				$reading->readingstatu_id=$readingstatu_id;
				$reading->save();
				DB::commit();
		    	return true;
		    }
			catch(\Exception $e) {
				DB::rollback();
				return false;
		    }
		}

		public function estatusPenultimaLectura($meter_id,$estatus) {

		    	$reading=Meter::find($meter_id)->objBeforeLastReadingMeter();
				$reading->readingstatu_id=$estatus;
				$reading->save();
				DB::commit();
		    	return true;
		}

		public  function changeValidateReading($type) {


		    DB::beginTransaction();
		    try {

				$this->validate=$type;
				$this->save();
				DB::commit();
		    	return true;
		    }
			catch(\Exception $e) {
				DB::rollback();
				return false;
		    }
		}
	//----------- Consultas ---------- //


	    public function objLecturaAnteriorMeterId() {

		 	// Lectura anterior del medidor a la lectura que indica el documento.

	     	return   self::where('readings.meter_id',$this->meter_id)
             ->where('readings.id','<=',$this->id)
             ->where('readings.estado_lectura',1)
             ->orderBy('id','desc')
             ->offset(1)
             ->first();
	    }






















}
