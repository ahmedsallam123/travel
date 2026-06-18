<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class RestaurantMenuCategory extends BaseModel
{
    use HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'status',
        'restaurant_id'
    ];
    protected $casts = [];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
}
