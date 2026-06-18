<?php

namespace App\Http\Resources_v2;

use App\Models\ReservationPayment;
use Illuminate\Http\Resources\Json\JsonResource;

class BaseSuitcaseReservationResource extends JsonResource
{

    public function toArray($request)
    {
        $payment = ReservationPayment::where('reservationable_id', $this->id)
            ->where('reservationable_type', 'App\Models\SuitcaseReservation')
            ->first();

        return [
            'id' => (int)$this->id,
            'title' => $this->suitcaseTripDate->suitcase->title,
            'image' => getFile($this->suitcaseTripDate->suitcase->image),
            'night_count' => (int)$this->suitcaseTripDate->suitcase->night_count,

            'transaction_id' => $payment ? (int) $payment->transaction_id : null,
            'date' => $this->suitcaseTripDate->from,
            'total_price_after_vat' => (int)$this->total_price_after_vat,
            'process' => (int)$this->process,



        ];
    }
}
