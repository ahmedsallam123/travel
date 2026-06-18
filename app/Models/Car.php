<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use App\Models\CarModel;
use App\Models\Company;

class Car extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'car_model_id',
        'company_id',
        'code',
        'plate_number',
        'status',
        'price_per_day',
        'price_per_day_foreign',
    ];

    protected $casts = [];

    public function CarModel ()
    {
        return $this->belongsTo(CarModel::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function drivers()
    {
        return $this->hasMany(CarDriver::class);
    }

    public function reservations()
    {
        return $this->hasMany(CarReservation::class);
    }

    
}
