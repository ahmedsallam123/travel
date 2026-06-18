<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class PlaceResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'module_id' => (int)$this->module_id,
            'module_type' =>(int) $this->module->type,
            'id' => (int)$this->id,
            'name' => $this->name,
            'image' => getFile($this->image),
        ];
    }
}
