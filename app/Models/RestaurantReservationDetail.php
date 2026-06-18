<?php

namespace App\Models;

use App\Models\BaseModel;


class RestaurantReservationDetail extends BaseModel
{
    protected $fillable = [

        'restaurant_menu_id',
        'count',
        'restaurant_reservation_id',
    ];
    protected $casts = [];





    public function restaurantMenu()
    {
        return $this->belongsTo(RestaurantMenu::class);

    }

    public function  restaurantReservation()
    {
        return $this->belongsTo(RestaurantReservation::class);

    }

}
