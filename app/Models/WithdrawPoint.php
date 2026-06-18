<?php

namespace App\Models;

class WithdrawPoint extends BaseModel
{
    protected $fillable = [
        'user_id',
        'payment_method_id',
        'type',
        'points',
        'number',
    ];
    protected $casts = [
        'user_id' => 'integer',
        'payment_method_id' => 'integer',
        'points' => 'integer',
        'number' => 'string',
        'type' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

}
