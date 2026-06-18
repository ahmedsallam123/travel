<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantMenuReservationResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'title' => $this->restaurantMenu->title,
            'description' => $this->restaurantMenu->description,
            'image' => getFile($this->restaurantMenu->image),
            'count' => $this->count?(int)$this->count:null,
            'price_after_discount' =>$this->restaurantMenu->discount!== 0? (double)$this->restaurantMenu->price - ($this->restaurantMenu->price * $this->restaurantMenu->discount / 100) : (double)$this->restaurantMenu->price,
            ];
    }


}
