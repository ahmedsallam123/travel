<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{




    protected $fillable = [
        'subject',
        'user_id',
        'module_id',
        'message',
        "type"
    ];

    use HasFactory;

    public function module()
    {
        return $this->belongsTo(Module::class);
    }
}
