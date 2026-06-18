<?php

namespace App\Models;

use App\Models\BaseModel;


class RateDetail extends BaseModel
{
    protected $fillable = [
        'rate_id',
        'key',
        'value',
    ];
    protected $casts = [];




}
