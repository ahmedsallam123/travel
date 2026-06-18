<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class OrganizationHour extends BaseModel
{
    use HasFactory , HasTranslations;
    public $translatable = ['name', 'about'];

protected $fillable = [
        'organization_id',
        'from',
        'to',
        'from_day',
        'to_day',
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

}
