<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class SuitcaseResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => (int)$this->id,
            'title' => $this->title,
            'price' => (float)$this->price,
            'discount' => (float)$this->discount,
            'rules' => $this->rules,
            'price_after_discount' => (float)$this->price_after_discount(),
            'image' => getFile($this->image),

        ];
    }
    public function price_after_discount()
    {
        return $this->discount !== 0 ? $this->price - ($this->price * $this->discount / 100) : $this->price;
    }
}
