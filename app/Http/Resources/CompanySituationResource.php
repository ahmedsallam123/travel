<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanySituationResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id' => (int)$this->id,
            'company_id' => $this->company_id,
            'name' => $this->name,
            'latitude' => $latitude,
            'longitude' => $longitude,


        ];
    }
}
