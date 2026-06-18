<?php

namespace App\Models;

use App\Models\BaseModel;


class Bus extends BaseModel
{
    protected $fillable = [
        'bus_model_id',
        'code',
        'status',
        'company_id',
        'plate_number',
    ];
    protected $casts = [];


    public function busModel()
    {
        return $this->belongsTo(BusModel::class);

    }

    public function company()
    {
        return $this->belongsTo(Company::class);

    }

    public function bus_reservation(){
        return $this->hasMany(BusReservation::class);
    }


}
