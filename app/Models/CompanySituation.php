<?php

namespace App\Models;

use App\Models\BaseModel;
use App\Models\City;
use Spatie\Translatable\HasTranslations;


class CompanySituation extends BaseModel
{
    use  HasTranslations;

    public $translatable = ['name'];
    protected $fillable = [
        'company_id',
        'city_id',
        'name',
        'location',
        'status',
    ];
    protected $casts = [];


    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id', 'id');

    }


    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');

    }

}
