<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CityResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;

        return [

            'id'=>(int)$this->id,
            'name'=>$this->name,
            'latitude'=>$latitude,
            'longitude'=>$longitude,
            'country'=>new CountryResource(resource: $this->country),
        ];
    }
}
