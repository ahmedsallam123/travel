<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\User;


class BusReservation extends BaseModel
{
    protected $fillable = [
        'reference_id',
        'departure_bus_time_id',
        'return_bus_time_id',
        'departure_date',
        'return_date',
        'is_departure',
        'total_price',
        'total_price_after_vat',
        'discount',
        'departure_guests',
        'return_guests',
        'chairs',
        'process',
        'user_id',
    ];
    protected $casts = [];


    public function form_bus_time()
    {
        return $this->belongsTo(BusTime::class, 'departure_bus_time_id', 'id');
    }

    public function to_bus_time()

    {
        return $this->belongsTo(BusTime::class, 'return_bus_time_id', 'id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');

    }

    public function busReservationDetails()
    {
        return $this->hasMany(BusReservationDetail::class);
    }

    public function payments()
    {
        return $this->morphOne(ReservationPayment::class, 'reservationable');
    }


}
