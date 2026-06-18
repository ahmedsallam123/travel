<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class Offer extends BaseModel
{
    use HasTranslations;
    protected $fillable = ['id', 'image', 'title', 'description', 'from', 'to', 'vendor_id', 'discount', 'status', 'created_at', 'updated_at'];
    protected $casts = [];
    public array $translatable = [
        'title',
        'description',
    ];
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }
}
