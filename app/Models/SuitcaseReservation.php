<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuitcaseReservation extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'suitcase_trip_date_id',
        'guests',
        'discount',
        'total_price',
        'total_price_after_vat',
    ];

    public function suitcaseTripDate()
    {
        return $this->belongsTo(SuitcasteTripDate::class);
    }
}
