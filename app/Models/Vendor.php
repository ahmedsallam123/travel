<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;
use Tymon\JWTAuth\Contracts\JWTSubject;


class Vendor extends Authenticatable implements JWTSubject
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'username',
        'password',
        'national_id',
        'status',
        'image',
        'otp',
        'otp_expire_at',
    ];
    protected $casts = [];



    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function organizations()
    {
         return $this->hasMany(Company::class);
    }

    public function lodges()
    {
        return $this->hasMany(Lodge::class);
    }

    public function organizationReservation()
    {
        return $this->hasMany(OrganizationReservation::class);
    }

    public function company()
    {
        return $this->hasMany(Company::class);
    }

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class);
    }

    public function getJWTCustomClaims()
    {
        return [];
    }


 public function vendor_modules()
    {
        return $this->hasMany(VendorModule::class);
    }

}
