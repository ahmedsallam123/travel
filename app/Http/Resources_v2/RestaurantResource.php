<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantResource extends JsonResource
{


    public function toArray($request)
    {

        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'latitude' => (double) $latitude,
            'longitude' => (double) $longitude,
            'has_menu' => (int) $this->has_menu,
            'is_open' => (int) $this->is_open,

            'rule' => $this->rule ?? '',
            'about' => $this->about,
            'category' => RestaurantGategoryResource::make($this->category),
            'rates' => RateResource::collection($this->rate),
            'times' => RestaurantTimeResource::collection($this->times),
            'media' => $this->media->count() !== 0 ? $this->media->map(fn($m) => getFile($m->image))->values() :
                [getFileWithName($this->name)],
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
