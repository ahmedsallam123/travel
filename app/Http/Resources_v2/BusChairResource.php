<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BusChairResource extends JsonResource
{

    public function toArray($request)
    {


        return [
            'id' => (int)$this->id,
            'number' => (int)$this->number,
            'status' => (int)$this->status,

        ];
    }
}
