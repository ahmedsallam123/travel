<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_id',
        'payment_status',
        'reservationable_id',
        'reservationable_type',
        'payment_response',
        'total_price',
        'transaction_id',
        'module',
    ];

    public function modelable()
    {
        return $this->morphTo();
    }




}
