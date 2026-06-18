<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;


class ModelFacility extends Model
{
    protected $fillable = [
        'facility_id',
        'model_type',
        'model_id',
    ];
    protected $casts = [];


    public function facility()
    {
        return $this->belongsTo(Facility::class);
    }

    public function model()
    {
        return $this->morphTo();
    }



}
