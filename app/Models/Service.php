<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\Module;
use Spatie\Translatable\HasTranslations;


class Service extends BaseModel
{
    use HasTranslations;
    protected $translatable = ['title'];
    protected $fillable = [
        'title',
        'image',
        'status',
        'module_id',
    ];
    protected $casts = [];




    public function module()
    {
        return $this->belongsTo(Module::class);

    }

}
