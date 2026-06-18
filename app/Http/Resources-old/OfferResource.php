<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class OfferResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => (int)$this->id,
            'title' => $this->title,
            'discount' => (int)$this->discount,
            'image' => getFile($this->image),
            'description' => $this->description,
            'from' => $this->from,
            'to' => $this->to,
            'model_type' => Str::lower(class_basename($this->model_type)),
            'model_type' =>str::lower(class_basename($this->model_type)),
            'model_id' => $this->model_id

        ];
    }
}
