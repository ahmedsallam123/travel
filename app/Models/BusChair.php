<?php

namespace App\Models;

use App\Models\BaseModel;


class BusChair extends BaseModel
{
    protected $fillable = [
        'bus_id',
        'number',
        'status',
    ];

    protected $casts = [];

    public function bus()
    {
        return $this->belongsTo(Bus::class);

    }

}
