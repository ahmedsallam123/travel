<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Module extends Model
{

    use HasFactory,HasTranslations;

    protected $fillable = [
        'name',
        'image',
        'type',
    ];



    public $translatable = ['name'];


}
