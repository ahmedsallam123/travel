<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class SubServiceResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;
        return [
            'id'=>(int)$this->id,
            'logo'=>getFile($this->logo),
            'title'=>$this->title,
            'about'=>$this->about,
            'latitude' =>(string) $latitude,
            'longitude' => (string)$longitude,
            'whatsapp' => $this->whatsapp,
            'phone' => $this->phone,
            'images'=>$this->media->map(function($media){
                return getFile($media->image);
            }),
            'is_fav'=> auth('api')->check() &&
                $this->fav &&
                $this->fav->where('user_id', auth('api')->id())
                    ->where('model_id', $this->id)
                    ->where('model_type', 'App\Models\SubService')
                    ->first(),
            'rate' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\SubService')->avg('average') ?? 0 : 0,
            'users' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\SubService')->count() : 0,
        ];
    }
}
