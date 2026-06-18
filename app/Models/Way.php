<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Module;
use Spatie\Translatable\HasTranslations;


class Way extends BaseModel
{
    use HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'image',
        'module_id',
        'status',
        "way_service_category_id",
    ];
    protected $casts = [];

    public function module()
    {
        return $this->belongsTo(Module::class, 'module_id', 'id');
    }

    
}
