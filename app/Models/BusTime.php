<?php

namespace App\Models;

use App\Models\BaseModel;


class BusTime extends BaseModel
{
    protected $fillable = [
        'from_time',
        'to_time',
        'from_day',
        'to_day',
        'price',
        'bus_id',
        'from_company_situation_id',
        'to_company_situation_id',
    ];
    protected $casts = [];


    public function bus()
    {
        return $this->belongsTo(Bus::class);
    }


    public function company()
    {
        return $this->bus->company();
    }


    public function fromCompanySituation()
    {
        return $this->belongsTo(CompanySituation::class, 'from_company_situation_id');
    }

    public function toCompanySituation()
    {
        return $this->belongsTo(CompanySituation::class, 'to_company_situation_id');
    }



}
