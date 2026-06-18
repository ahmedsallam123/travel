<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class HomeResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'modules'=>ModuleResource::collection($this->resource['modules']),
            'reservation_modules'=>ModuleResource::collection($this->resource['reservation_modules']),
            'offers' => OfferResource::collection($this->resource['offers']),
            'suitcases' => SuitcaseResource::collection($this->resource['suitcases']),
        ];
    }
}
