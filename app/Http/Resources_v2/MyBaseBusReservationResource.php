<?php

namespace App\Http\Resources_v2;

use App\Models\ReservationPayment;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class MyBaseBusReservationResource extends JsonResource
{

    public function toArray($request)
    {

        $payment = ReservationPayment::where('reservationable_id', $this->id)
            ->where('reservationable_type', 'App\Models\BusReservation')
            ->first();
        return [
            'id' => (int) $this->id,
            'bus' => $this->form_bus_time->bus->company->name,
            'company_image' => getFile($this->form_bus_time->bus->company->image),
            'capacity' => (int) $this->form_bus_time->bus->busModel->chairs,
            'departure_time' => Carbon::parse($this->form_bus_time->from_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'return_time' => $this->return_bus_time_id ? Carbon::parse($this->to_bus_time->from_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') : null,
            'transaction_id' => $payment ? (int) $payment->transaction_id : null,
            'process' => (int) $this->process,
            'departure_date' => $this->departure_date,
            'return_date' => $this->return_date,
            'total_price' => $this->total_price_after_vat,
            'is_departure' => (int) $this->is_departure,
            'discount' => $this->discount,

        ];
    }

}
