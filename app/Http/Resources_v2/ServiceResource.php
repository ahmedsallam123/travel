<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{

    public function toArray($request)
    {

        return [

            'id'=>(int)$this->id,
            'title'=>$this->title,
            'image'=>getFile($this->image),
        ];
    }
}
