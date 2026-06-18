<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class BusModel extends BaseModel
{

    use HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'chairs',
        'status',
    ];
    protected $casts = [];

}
