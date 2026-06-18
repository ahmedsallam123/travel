<?php

namespace App\Http\Resources_v2;

use App\Models\ReservationPayment;
use Illuminate\Http\Resources\Json\JsonResource;

class MyBaseRoomReservationResource extends JsonResource
{
    public function toArray($request)
    {
        $payment = ReservationPayment::where('reservationable_id', $this->id)
            ->where('reservationable_type', 'App\Models\RoomReservation')
            ->first();

        return [
            'id' => (int) $this->id,
            'lodge' => new BaseLodgeResource(
                $this->roomReservationDetails->first()?->room?->lodge
            ),
            'transaction_id' => $payment?->transaction_id,
            'process' => (int) $this->process,
            'from' => $this->from,
            'total_nights' => (int) $this->total_nights,
            'total_price' => $this->total_price_after_vat,
            'discount' => (int) $this->discount,
        ];
    }
}
