<?php

namespace App\Models;

class PaymentMethod extends BaseModel
{
    protected $fillable = [
        'name',
        'need',
        'status',
    ];
    protected $casts = [
        'name' => 'string',
        'need' => 'boolean',
        'status' => 'boolean',
    ];

}
