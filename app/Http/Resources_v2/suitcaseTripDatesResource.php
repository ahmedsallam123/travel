<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class suitcaseTripDatesResource extends JsonResource
{

    public function toArray($request)
    {

        return [

            'id' => (int)$this->id,
            'from' => $this->from,
            'to' => $this->to,
            'available' => (int)$this->subscriber_count - (int)$this->used,
        ];
    }
}
