<?php

namespace App\Models;


use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class CarDriver extends BaseModel
{
    use HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [

        'car_id',
        'driver_name',
        'driver_phone',
        'national_id',
        'status',
    ];
    protected $casts = [];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    public function reservations()
    {
        return $this->hasMany(CarReservation::class, 'driver_id');
    }
}
