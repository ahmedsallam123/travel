<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{




    use HasFactory;

    protected $fillable = [
        'name',
        'phone_id',
        "phone",
        'code',
        'email',
        'image',
        'google_image',
        'google_id',
        'email_verify',
        'status',
        'otp',
        'otp_expire_at',
        'password',
        'points',
        'auth_uuid',
        'parent_code',
        "user_mail_id"
    ];



    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->auth_uuid = (string) Str::uuid();
        });
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }


    public function getJWTCustomClaims()
    {
        return [];
    }



    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }


    public function userMail()
    {
        return $this->belongsTo(UserMail::class, "user_mail_id", "id");
    }

    public function withdrawPoint()
    {
        return $this->hasMany(WithdrawPoint::class);
    }

    public function getRoomReservationCountAttribute()
    {
        return $this->roomReservations()->count();
    }

    public function roomReservations()
    {
        return $this->hasMany(RoomReservation::class);
    }

    public function busReservation()
    {
        return $this->hasMany(BusReservation::class);
    }

    public function carReservations()
    {
        return $this->hasMany(CarReservation::class);
    }

    public function getBusReservationCountAttribute()
    {
        return $this->busReservation()->count();
    }

    public function organizationReservations()
    {
        return $this->hasMany(OrganizationReservation::class);
    }

    public function getOrganizationReservationCountAttribute()
    {
        return $this->organizationReservations()->count();
    }

    public function resturantReservations()
    {
        return $this->hasMany(RestaurantReservation::class);
    }

    public function getResturantReservationCountAttribute()
    {
        return $this->resturantReservations()->count();
    }




}
