<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class Document extends Model {

	protected $guarded=['id'];
	// protected $with=['details'];

    public function getTotalAttribute(){
		return $this->details->sum('total');
	}


	// ------------------ Relaciones ------------------ //

        public function payment() {

            return $this->belongsToMany(Payment::class)
                ->withPivot('estado_abono','id','abono')
                ->wherePivot('estado_abono',1)
                ->where('estado_pago',1)
                ->withTimestamps();
        }

        public function parents() {

			return $this->hasMany(Document::class,'parent_id')
				->where('documents.estado_documento',1)
				->whereNotNull('documents.parent_id');
		}

		public function details() {

			return $this->hasMany(Detail::class)
            ->where('details.estado_detalle',1);
		}

		public function meter()	{

			return $this->BelongsTo(Meter::class);
		}

		public function barcode() {

			return $this->hasOne(Barcode::class);
		}

		public function customer() {

			return $this->belongsTo(Customer::class);
		}

		public function reading() {

			return $this->belongsTo(Reading::class);
		}

		public function typedocument() {

			return $this->belongsTo(Typedocument::class);
		}

		public function documentPayments() {

			return $this->hasMany(DocumentPayment::class);
		}

		public function agreement() {

			return $this->belongsTo(Agreement::class);
		}

		public function caf() {

			return $this->belongsTo(Caf::class);
		}

	// ------------------ Funciones ---------------- //

		public function sumaTotal() {
			return self::join('details','documents.id','details.document_id')
				->where('details.estado_detalle',1)
				->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad'));
		}

		public function sumaTotalSinSubsidios() {
            return self::join('details','documents.id','details.document_id')
				->where('details.estado_detalle',1)
				->whereNotIn('details.service_id',[11])
				->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad'));
		}

        public function montoSubsidio() {
            return self::join('details','documents.id','details.document_id')
				->where('details.estado_detalle',1)
				->where('details.service_id',11)
				 ->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad'));
		}

        public function montoCuotaConvenio() {
            return self::join('details','documents.id','details.document_id')
				->where('details.estado_detalle',1)
				->where('details.service_id',9)
				 ->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad'));
		}

		public function saldo() {

			return $this->sumaTotal() - $this->abonos();
		}

		public function sumaNetoSinSubsidios() {

			return self::join('details','documents.id','details.document_id')
                ->where('details.detailstate_id',1)
                ->whereNotIn('details.service_id',[26])
                ->where('details.document_id',$this->id)
                ->sum(db::raw('details.valor*details.cantidad'));
		}

		public function sumaNeto() {

			return self::join('details','documents.id','details.document_id')
				->where('details.detailstate_id',1)
				->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad'));
		}

		public function sumaIva() {

			return self::join('details','documents.id','details.document_id')
				->where('details.detailstate_id',1)
				->where('details.document_id',$this->id)
				->sum(db::raw('details.valor*details.cantidad*0.19'));
		}

		public function abonos(){

			return self::join('document_payment','document_payment.document_id','documents.id')
				->where('document_payment.estado_abono',1)
				->where('document_payment.document_id',$this->id)->sum('abono');
		}

		//Entrega la lectura del documento anterior del cliente ej:si se esta consultando el documento de noviembre entrega la lectura de octubre !!!! SOLO PARA AVISOS DE COBRO !!!!

		public function objDocumentoAnterior(){

			return Reading::join('documents','documents.reading_id','=','readings.id')
				->where('documents.meter_id',$this->meter_id)
				->where('documents.id','<=',$this->document_id)
				->whereNotNull('documents.meter_id')
				->whereIn('documents.typedocument_id',[1,11])
				->where('readingstatu_id','=',1)->where('documents.id','<',$this->document_id)
				->select('documents.id as document_id','readings.id as reading_id','readings.lectura as lectura',
					'documents.estado_documento','documents.condicion_documento','documents.typedocument_id',
					'documents.created_at')
				->orderBy('documents.id','desc')
				->first();
		}

		// (ALTERADO 20220711) : SE AGREGO LA CONDICION ->whereNotNull('documents.reading_id')
		//public function objDocumentBeforeCommit() {

		// return 	self::where('documents.meter_id','=',$this->meter_id)->where('documents.id','<=',$this->id)->whereNotNull('documents.meter_id')->whereIn('documents.typedocument_id',[1,11])->where('estado_documento','=',1)->where('documents.id','<',$this->id)->orderBy('documents.id','desc')->first();
		// }

		public function objDocumentBeforeCommit(){
			return 	self::where('documents.meter_id','=',$this->meter_id)
				->where('documents.id','<=',$this->id)
				->whereNotNull('documents.meter_id')
				->whereNotNull('documents.reading_id')
				->whereIn('documents.typedocument_id',[1,11])
				->where('estado_documento','=',1)
				->where('documents.id','<',$this->id)
				->orderBy('documents.id','desc')
				->first();
		}

		public function changePreviousDocumentStatus($condicion_documento){
			$objDocumentBeforeCommit=$this->objDocumentBeforeCommit();
			$objDocumentBeforeCommit->condicion_documento=$condicion_documento;
			//dd($objDocumentBeforeCommit->condicion_documento);
			$objDocumentBeforeCommit->save();
			return true;
		}

		public function changeStatus($condicion_documento){
			$this->condicion_documento=$condicion_documento;
			$this->save();
		}

		public function isNotificationDocument(){
			return $this->typedocument_id ==1;
		}

		public function isTaxDocument(){
			return $this->typedocument_id ==11;
		}

		public function bitacora(){
			return $this->typedocument_id ==11;
		}

		public static function arrayObjDocumentsByStatus($status){
			return self::where('documents.estado_documento',1)->where('documents.condicion_documento',$status)->get();
		}

		public static function arrayObjDocumentsBillingInProgress(){
			return self::join('readings','readings.id','documents.reading_id')
				->where('documents.estado_documento',1)
				->where('documents.condicion_documento',2)
				->where('readings.condicion_lectura',1)
				->where('readings.estado_lectura',1)
				->where('readings.validate',1)
				->orderBy('documents.meter_id','asc')
				->select(DB::raw('readings.id as reading_id'),'readings.*','documents.*')
				->get();
		}

        public function scopeVigente(Builder $query){
			$query->where('detailstate_id',1);
		}

}
