<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Suitcase extends Model
{
    use HasFactory;
    use HasTranslations;

    public $translatable = ['title', 'description'];

    protected $fillable = [

        'title',
        'description',
        'price',
        'rule',
        'image',
        'night_count',
        'discount',
        'subscriber_count',
        'status',
        'vendor_id',
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function suitcaseTripDates()
    {
        return $this->hasMany(SuitcasteTripDate::class);
    }
}
