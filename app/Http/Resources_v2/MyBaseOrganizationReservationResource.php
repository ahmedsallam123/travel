<?php

namespace App\Http\Resources_v2;

use App\Models\ReservationPayment;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MyBaseOrganizationReservationResource extends JsonResource
{

    public function toArray($request)
    {

        //test

        $payment = ReservationPayment::where('reservationable_id', $this->id)
            ->where('reservationable_type', 'App\Models\OrganizationReservation')
            ->first();
        return [
            'id' => (int)$this->id,
            'way_service'=>$this->wayService->name,
            'organization'=>$this->wayService->organization->name,
            'date'=> $this->date?Carbon::parse($this->date)->format('d-m-Y'):null,
            'transaction_id' => $payment ? $payment->transaction_id : null,
            'rate' => $this->rate ? $this->rate->where('model_id', $this->id)
                ->where('model_type', 'App\Models\Organization')->avg('average') : 0,
            'process' => (int)$this->process,

            'total_price' => $this->total_price_after_vat,
            'discount' => $this->discount,

        ];
    }

}
