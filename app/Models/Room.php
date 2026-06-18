<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Room extends BaseModel
{
    use HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'beds',
        'price',
        'status',
        'lodge_id',
        'type',
        'recommend_id',
    ];
    protected $casts = [];




    public function recommend()
    {
        return $this->belongsTo(Room::class);

    }


    public function lodge()
    {
        return $this->belongsTo(Lodge::class);
    }

    public function reservations()
    {
        return $this->hasMany(RoomReservationDetail::class, 'room_id');
    }

    public function modelFacilities()
    {
        return $this->morphMany(ModelFacility::class, 'model');
    }




}
