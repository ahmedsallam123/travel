<?php

namespace App\Models;

use App\Models\BaseModel;


class RestaurantReservation extends BaseModel
{

    protected $fillable = [
        'user_name',
        'user_phone',
        'client_count',
        'total_price',
        'discount',
        'total_price_after_vat',
        'process',
        'date',
        'user_id',
        'count',
        'restaurant_id',
        'cancelled_at',
    ];
    protected $casts = [];


    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);

    }

    public function restaurantReservationDetauls()
    {
        return $this->hasMany(RestaurantReservationDetail::class);
    }


    public function payments()
    {
        return $this->morphOne(ReservationPayment::class, 'reservationable');
    }



}
