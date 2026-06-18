<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseLodgeResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'latitude' => (float)$latitude,
            'longitude' => (float)$longitude,
            'place_id' => (int)$this->place_id,
            'rules' => $this->lodgesRule->rule ?? '',
            'media' => $this->media->count() !== 0 ? asset($this->media->first()->image) : getFileWithName($this->name),
            'rate' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Lodge')->avg('average') : 0,
            'users' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Lodge')->count() : 0,
            'is_fav' => auth('api')->check() && $this->fav && $this->fav->where('user_id', auth('api')->id())
                ->where('model_id', $this->id)
                ->where('model_type', 'App\Models\Lodge')
                ->first(),

            "is_offered" => $this->is_offered(),
            'offer_discount' =>  (int) $this->getOfferData("discount")


        ];
    }
}
