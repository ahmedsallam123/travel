<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class RestaurantHours extends BaseModel
{
    use HasTranslations;


    protected $fillable = [
        'restaurant_id',
        'fromDay',
        'toDay',
        'from',
        'to',
    ];
    protected $casts = [];





    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }



}
