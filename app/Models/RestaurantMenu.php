<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class RestaurantMenu extends BaseModel
{
    use HasTranslations;

    public $translatable = ['title', 'description'];
    protected $fillable = [
        'title',
        'image',
        'description',
        'price',
        'discount',
        'status',
        'restaurant_id',
        'restaurant_menu_category_id',
    ];
    protected $casts = [];




    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function restaurantMenuCategory()
    {
        return $this->belongsTo(RestaurantMenuCategory::class);
    }

}
