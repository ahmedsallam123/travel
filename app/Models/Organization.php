<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Vendor;
use Spatie\Translatable\HasTranslations;


class Organization extends BaseModel
{
    use HasTranslations;

    public $translatable = ['name', 'about'];
    protected $fillable = [
        'name',
        'location',
        'phone',
        'whatsapp',
        'about',
        'logo',
        'way_id',
        'rule',
        'vat',
        'status',
        'vendor_id',
    ];
    protected $casts = [

    ];

    public function times()
    {
        return $this->hasMany(OrganizationHour::class);

    }

    public function modelFacilities()
    {
        return $this->morphMany(ModelFacility::class, 'model');
    }






    public function way()
    {
        return $this->belongsTo(Way::class, 'way_id', 'id');

    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id', 'id');

    }

    public function media()
    {
        return $this->morphMany(Media::class, 'modelable');

    }

    public function rate()
    {
        return $this->morphMany(Rate::class, 'model');
    }

    public function wayServices()
    {
        return $this->hasMany(WayService::class, 'organization_id', 'id');

    }
    public function fav()

    {
        return $this->morphMany(Fav::class, 'model');
    }
    
    
    public function offers()
    {
        return $this->morphMany(Offer::class, 'model');
    }

    public function is_offered()
    {
        $obj = $this->offers()
        ->where('model_id', $this->id)
        ->where('to', '>=', now())
        ->where('status', true)
        ->where('model_type', self::class)->first();
        return $obj ? true : false;
    }

    public function getOfferData($key)
    {
        $offer = $this->offers()
            ->where('model_id', $this->id)
            ->where('to', '>=', now())
            ->where('status', true)
            ->where('model_type', self::class)->first();

        return $offer ? $offer->$key : 0;
    }


}
