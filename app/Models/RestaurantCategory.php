<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Module;
use Spatie\Translatable\HasTranslations;


class RestaurantCategory extends BaseModel
{
    use  HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'status',
        'module_id',
    ];
    protected $casts = [];



    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id', 'id');
    }
}
