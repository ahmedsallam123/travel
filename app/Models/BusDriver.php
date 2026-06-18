<?php

namespace App\Models;

use App\Models\BaseModel;


class BusDriver extends BaseModel
{
    protected $fillable = [

        'bus_id',
        'driver_name',
        'driver_phone',
        'national_id',
        'status',
    ];
    protected $casts = [];

}
