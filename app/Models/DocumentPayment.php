<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class DocumentPayment extends Pivot
{
	protected $guarded=['id'];

	public function document() {

		return $this->belongsTo(Document::class);
	}

    public function payment() {

		return $this->belongsTo(Payment::class);
	}

	public function abonos() {
		return self::where('document_id',$this->document_id)
			->where('document_payment.documentpaymentstate_id',1)
			->sum('abono');
	}
}
