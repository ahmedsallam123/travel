<?php

namespace App\Models;

use Spatie\Translatable\HasTranslations;


class Package extends BaseModel
{

    use HasTranslations;

    protected $fillable = [];
    protected $casts = [];

    public array $translatable = [
        'name',
    ];
}
