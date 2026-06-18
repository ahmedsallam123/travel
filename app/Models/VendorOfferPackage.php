<?php

namespace App\Models;

class VendorOfferPackage extends BaseModel
{
    protected $fillable = [];
    protected $casts = [];



    public function package()
    {
        return $this->belongsTo(Package::class, 'package_id');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }
}
