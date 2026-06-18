<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseSubServiceResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id' => (int)$this->id,
            'title' => $this->title,
            'logo' => getFile($this->logo),
            'latitude' => $latitude,
            'longitude' => $longitude,
            'whatsapp' => $this->whatsapp,
            'phone' => $this->phone,
            'rate' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\SubService')->avg('average') ?? 0 : 0,
            'users' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\SubService')->count() : 0,
            'is_fav'=> auth('api')->check() &&
                $this->fav &&
                $this->fav->where('user_id', auth('api')->id())
                    ->where('model_id', $this->id)
                    ->where('model_type', 'App\Models\SubService')
                    ->first(),


        ];
    }
}
