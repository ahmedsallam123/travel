<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Restaurant extends BaseModel
{

    use HasTranslations;

    public $translatable = ['name','about'];
    protected $fillable = [
        'name',
        'logo',
        'about',
        'vat',
        'rule',
        'location',
        'restaurant_category_id',
        'vendor_id',
        'status',
        'has_menu',
    ];
    protected $casts = [];

    public function category()
    {
        return $this->belongsTo(RestaurantCategory::class,'restaurant_category_id');
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'modelable');

    }

    public function rate()
    {
        return $this->morphMany(Rate::class, 'model');
    }
    public function fav()

    {
        return $this->morphMany(Fav::class, 'model');
    }

    public function times()
    {
        return $this->hasMany(RestaurantHours::class);

    }

    public function vendor(){
        return $this->belongsTo(Vendor::class , "vendor_id");
    }


    public function reservations()
    {
        return $this->hasMany(RestaurantReservation::class);
    }

    public function restaurantMenu()
    {
        return $this->hasMany(RestaurantMenu::class);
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
