<?php

namespace App\Models;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Model;


class Rate extends Model
{
    protected $fillable = [
        'user_id',
        'module_id',
        'model_type',
        'model_id',
        'comment',
        'average',
        'ratable_type',
        'ratable_id'
    ];
    protected $casts = [];



    public function ratable()
    {
        return $this->morphTo();
    }


    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function model()
    {
        return $this->morphTo();
    }


    public function module()
    {
        return $this->belongsTo(Module::class);
    }




}
