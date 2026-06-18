<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;

class CarModel extends BaseModel
{
    use HasFactory;
    use HasTranslations;

    

    public $translatable = ['name'];
    protected $fillable = [
        'name',
        'chairs',
        'status',
        'price_per_day',
        'price_per_day_foreign',
        
    ];
    protected $casts = [
        'name' => 'array',
        'chairs' => 'integer',
        'status' => 'boolean',
    ];

    public function cars() 
    {
        return $this->hasMany(Car::class, 'car_model_id');
    }
}
