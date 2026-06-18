<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusReservationDetail extends Model
{
    use HasFactory;

    protected $table = 'bus_reservation_details';

    protected $fillable = [
        'bus_reservation_id',
        'bus_chair_id',
        'departure_bus_time_id',
        'return_bus_time_id',
    ];

    public function busReservation()
    {
        return $this->belongsTo(BusReservation::class);
    }

    public function busChair()
    {
        return $this->belongsTo(BusChair::class);
    }
}
