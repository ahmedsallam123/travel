<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends BaseModel
{




    protected $fillable=[
        'user_id',
        'title',
        'body',
        'seen',
        'module_id',
        'reference_id',
        'reference_table',

    ];

    use HasFactory;

}
