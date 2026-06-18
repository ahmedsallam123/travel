<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class GeneralSetting extends Model
{




    use HasFactory,HasTranslations;

    protected $fillable = [
        'key',
        'value',
        'vendor_id',
        "guard_name",
    ];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);

    }
}
