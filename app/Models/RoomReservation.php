<?php
namespace App\Models;

class RoomReservation extends BaseModel
{
    protected $fillable = [
        'from',
        'to',
        'user_id',
        'process',
        'total_price',
        'total_nights',
        'total_price_after_vat',
        'discount',
        'is_offered',
        'offer_id',
        'offer_percentage',
        'guest',
    ];

    


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function roomReservationDetails()
    {
        return $this->hasMany(RoomReservationDetail::class);
    }


    public function payments()
    {
        return $this->morphOne(ReservationPayment::class, 'reservationable');
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }


}
