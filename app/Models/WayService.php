<?php

namespace App\Models;

use App\Models\BaseModel;
use Spatie\Translatable\HasTranslations;


class WayService extends BaseModel
{

    use HasTranslations;

    protected $table = 'way_services';

    public $translatable = ['name'];

    protected $fillable = [
        'name',
        'price',
        'status',
        'organization_id',
    ];
    protected $casts = [];

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function organizationReservation()
    {
        return $this->hasMany(OrganizationReservation::class);
    }

    public function wayServiceCategory(){
        return $this->belongsTo(WayServiceCategory::class , "way_service_category_id");
    }


}
