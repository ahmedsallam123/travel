<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class SubService extends BaseModel
{
    use HasTranslations;
    protected $translatable = ['title', 'about'];
    protected $fillable = [
        'title',
        'logo',
        'service_id',
        'status',
        'location',
        'whatsapp',
        'phone',
        'about',
    ];
    protected $casts = [];
    public function media()
    {
        return $this->morphMany(Media::class, 'modelable');

    }

    public function rate()
    {
        return $this->morphMany(Rate::class, 'model');
    }

    public function fav()

    {
        return $this->morphMany(Fav::class, 'model');
    }


    public function service()
    {
        return $this->belongsTo(Service::class);
    }


}
