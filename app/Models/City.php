<?php

namespace App\Models;
use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class City extends BaseModel
{

    use HasTranslations;

    public array $translatable = [
        'name',
    ];

    protected $fillable = ['name','status','country_id','location'];
    protected $casts = [];




    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function fromReservations()
    {
        return $this->hasMany(CarReservation::class, 'from_city_id');
    }

    public function toReservations()
    {
        return $this->hasMany(CarReservation::class, 'to_city_id');
    }

   

}
