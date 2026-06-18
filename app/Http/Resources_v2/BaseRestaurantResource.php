<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseRestaurantResource extends JsonResource
{

    public function toArray($request)
    {
        $is_offered = $this->is_offered($this);
        $offerDiscount = (float) $this->getOfferData("discount");
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'latitude' => (double) $latitude,
            'longitude' => (double) $longitude,
            'is_offered' => $is_offered,
            'offer_discount' =>  (int) $offerDiscount,
            //            'rules' => $this->lodgesRule->rule ?? '',
            'category' => RestaurantGategoryResource::make($this->category),
            'logo' => getFile($this->logo),
            'media' => $this->media->count() !== 0 ? getFile($this->media->first()->image) :
                getFileWithName($this->name),
            'rate' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)
                ->where('model_type', 'App\Models\Restaurant')->avg('average') : 0,
            'users' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)
                ->where('model_type', 'App\Models\Restaurant')->count() : 0,
            'is_fav' => auth('api')->check() && $this->fav && $this->fav->where('user_id', auth('api')->id())
                ->where('model_id', $this->id)
                ->where('model_type', 'App\Models\Restaurant')
                ->first(),


        ];
    }
}
