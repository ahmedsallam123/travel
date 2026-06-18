<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointHistory extends BaseModel
{
    use HasFactory;

    protected $table = 'point_histories';
    protected $fillable = [
        'user_id',  
        'points',
        'reference_table',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
