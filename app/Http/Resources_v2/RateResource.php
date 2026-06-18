<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class RateResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => (int)$this->id,
            'name' => $this->user->name,
            'image' => getFile($this->user->image),
            'comment' => $this->comment,
            'average' => floor($this->average),



        ];
    }
}
