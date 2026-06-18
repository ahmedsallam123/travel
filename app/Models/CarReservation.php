<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use App\Models\User;
use App\Models\Car;
use App\Models\City;
use App\Models\CarDriver;



class CarReservation extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_id',
        'from_city_id',
        'to_city_id',
        'driver_id',
        'pickup_date',
        'return_date',
        'pickup_location',
        'return_location',
        'passengers_count',
        'with_driver',
        'price_per_day',
        'discount',
        'vat',
        'total_price',
        'days_count',
        'status',

    ];

    protected $casts = [];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function car()
    {
        return $this->belongsTo(Car::class,'car_id');
    }

    public function fromcity()
    {
        return $this->belongsTo(City::class,'from_city_id');
    }

    public function tocity()
    {
        return $this->belongsTo(City::class,'to_city_id');
    }

    public function driver() 
    {
        return $this->belongsTo(CarDriver::class,'driver_id');
    }

    

    


}
