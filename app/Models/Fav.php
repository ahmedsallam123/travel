<?php

namespace App\Models;

use App\Models\BaseModel;


class Fav extends BaseModel
{
    protected $fillable = [
        'user_id',
        'module_id',
        'model_type',
        'model_id',
    ];
    protected $casts = [];




}
