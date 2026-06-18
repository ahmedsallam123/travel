<?php

namespace App\Models;

use Spatie\Translatable\HasTranslations;

class WayServiceCategory extends BaseModel
{
    protected $table = 'way_service_categories';
    use HasTranslations;
    public $translatable = ['name'];
    protected $fillable = [];
    protected $casts = [];

    public function wayServices ()
    {
        return $this->hasMany(WayService::class, 'way_service_category_id', 'id');

    }

}
