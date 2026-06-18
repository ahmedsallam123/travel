<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Lodge extends BaseModel
{

    use HasTranslations;

    public $translatable = ['name', 'about'];
    protected $fillable = [
        'name',
        'about',
        'stars',
        'location',
        'status',
        'place_id',
        'vat',
        'city_id',
        'vendor_id',
    ];
    protected $casts = [];



    public function place()
    {

        return $this->belongsTo(Place::class);
    }

    public function city()
    {

        return $this->belongsTo(City::class);
    }

    public function vendor()
    {

        return $this->belongsTo(Vendor::class);
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'modelable');
    }

    public function modelFacilities()
    {
        return $this->morphMany(ModelFacility::class, 'model');
    }

    public function rate()
    {
        return $this->morphMany(Rate::class, 'model');
    }
    public function fav()

    {
        return $this->morphMany(Fav::class, 'model');
    }

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }

    public function lodgesRule()
    {
        return $this->hasOne(LodgeRule::class, 'lodge_id');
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
