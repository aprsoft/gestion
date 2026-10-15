<?php

namespace App\Models;

use App\Models\Reading;
use App\Models\Benefit;
use App\Models\Document;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Meter extends Model
{

  protected $guarded=['id'];
  // protected $with   =['customer'];

    //-------------------- Relaciones  --------------------//

        public function customer(){
            return $this->belongsToMany(Customer::class)
            ->withPivot('id','estado_contrato')
            ->orderBy('id','desc')
            ->wherePivot('estado_contrato','VIGENTE')
            ->withTimestamps();
        }

        public function customers(){
            // orderBy 'desc' se utiliza para que siempre muestre array[0] de la collection el _
            //cliente con contrato vigente.
            return $this->belongsToMany(Customer::class)
            ->withPivot('id','estado_contrato')
            ->orderBy('id','desc')
            ->withTimestamps();
        }

        public function contract(){
            return $this->hasMany(CustomerMeter::class)
            ->where('estado_contrato',1);
        }

        public function benefit(){
        return $this->hasMany(Benefit::class);
        }

        public function agreements(){
            return $this->hasMany(Agreement::class)
            ->where('estado_convenio','VIGENTE');
        }

        public function documents(){
            return $this->hasMany(Document::class)
            ->where('estado_documento',1);
        }

        public function readings(){
            return $this->hasMany(Reading::class)
            ->where('estado_lectura',1);
        }

        public function datos(){
            // crear codigo eloquent para facturacion con otra razon social
            return $this->hasMany(Addresse::class)
            ->where('state',1)
            ->where('customer_id',null)->first();
        }

    //-------------------- Consultas   --------------------//

        public function scopeContractStatus($query,$estado){
            return $query->where('estado_medidor',$estado)->get();
        }

        public function scopeActivos($query){
            return $query->where('estado_medidor','ACTIVO')->get();
        }

        public function scopeReservados($query){
             $query->where('estado_medidor','RESERVADO')->get();
        }

        public function scopeActivosReservados($query){
            return $query->whereIn('estado_medidor',[1,4])->orderBy('numero_medidor','asc')->get();
        }

    //-------------------- Funciones   --------------------//

        public function saldoPendiente() {

            $contract=CustomerMeter::where('customer_meter.estado_contrato','VIGENTE')
            ->where('customer_meter.meter_id',$this->id)
            ->first();

           return Document::join('details','details.document_id','documents.id')           
            ->where('documents.meter_id',$contract->meter_id)
            ->where('documents.customer_id',$contract->customer_id)
            ->where('estado_documento','VIGENTE')
            ->where('condicion_documento','MOROSO')
            ->sum('details.neto');        
        }

        // public function saldoPendiente() {
        //     $saldoPendiente=0;
        //     $documentosPendientes=Document::where('meter_id',$this->id)->where('estado_documento','VIGENTE')->where('condicion_documento','MOROSO')->get();

        //     foreach ($documentosPendientes as $documento) {

        //         $saldoPendiente+=$documento->details()->sum('neto');
        //     }

        //     return  $saldoPendiente;
        // }

        public function objUltimaLectura() {

            return  reading::where('meter_id',$this->id)->where('estado_lectura','VIGENTE')->where('validate','VALIDADA')->orderBy('id','desc')->first();
        }

        public function objPenultimaLectura() {

            return  reading::where('meter_id',$this->id)->where('validate','VALIDADA')->where('estado_lectura','VIGENTE')->orderBy('id','desc')->offset(1)->first();
        }

        public function diferencialLecturas() {

            return $this->objUltimaLectura()->lectura-$this->objPenultimaLectura()->lectura;
        }

        public function courtInProcess() {

            $customerMeter=CustomerMeter::where('meter_id',$this->id)->where('estado_contrato','VIGENTE')->first();

            if (!$customerMeter) {
                return false;
            }

            $numbeUnpaidDocuments=document::where('customer_id',$customerMeter->customer_id)
                            ->where('meter_id',$customerMeter->meter_id)
                            ->where('estado_documento','VIGENTE')
                            ->where('condicion_documento','MOROSO')
                            ->count();

            return $numbeUnpaidDocuments >= 3;             
        }

        public function grafico() {

            return \App\Models\Reading::where('meter_id', $this->id)
                ->orderBy('fecha', 'desc')
                ->take(12)
                ->get()
                ->reverse(); // Para mostrarlos en orden cronológico

        }

      
        
}



