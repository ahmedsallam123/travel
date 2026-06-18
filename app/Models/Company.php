<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Module;
use App\Models\Vendor;
use Spatie\Translatable\HasTranslations;


class Company extends BaseModel
{
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'image',
        'status',
        'vat',
        'module_id',
        'vendor_id',
        'location',
        'vat',
        'rule',
    ];
    protected $casts = [];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }


    public function module()
    {
        return $this->belongsTo(Module::class);
    }


    public function rate()
    {
        return $this->morphMany(Rate::class, 'model');
    }


    public function fav()

    {
        return $this->morphMany(Fav::class, 'model');
    }

    public function bus()
    {
        return $this->hasMany(Bus::class);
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
