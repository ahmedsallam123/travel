<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantMenuCategoryResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => (int)$this->id,
            'name' => $this->name,



        ];
    }
}
