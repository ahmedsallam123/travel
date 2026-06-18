<?php

namespace App\Models;
use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Facility extends BaseModel
{
    use HasTranslations;

    public array $translatable = [
        'name',
    ];


    protected $fillable = ['name','image','status','type'];
    protected $casts = [];




}
