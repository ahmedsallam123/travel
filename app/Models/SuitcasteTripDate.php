<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuitcasteTripDate extends BaseModel
{
    protected $table = 'suitcaste_trip_dates';
    protected $fillable = [];

   
    use HasFactory;

    public function suitcase()
    {
        return $this->belongsTo(Suitcase::class, 'suitcase_id');
    }
}
