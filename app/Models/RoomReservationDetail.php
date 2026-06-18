<?php

namespace App\Models;

use App\Models\BaseModel;


class RoomReservationDetail extends BaseModel
{
    protected $fillable = [
        'room_reservation_id',
        'room_id',
    ];
    protected $casts = [];


    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function roomReservation()
    {
        return $this->belongsTo(RoomReservation::class);
    }




}
