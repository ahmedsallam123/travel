<?php

namespace App\Models;
use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Coupon extends BaseModel
{
    use HasTranslations;

    public $translatable = [];

    protected $fillable = ['id','code','value','from','to','module_id','limit','used'];
    protected $casts = [];




    public function module()
    {
        return $this->belongsTo(Module::class);
    }

}
