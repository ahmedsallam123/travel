<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizationReservation extends BaseModel
{
    use HasFactory;

    protected $table = 'organization_reservations';

    protected $fillable = [
        'way_service_id',
        'date',
        'user_name',
        'client_count',
        'user_phone',
        'user_id',
        'process',
        'cancelled_at',
    ];

    public function wayService()
    {
        return $this->belongsTo(WayService::class);
    }

    public function payments()
    {
        return $this->morphOne(ReservationPayment::class, 'reservationable');
    }
    public function user()
    {
        return $this->belongsTo(User::class);

    }

}
