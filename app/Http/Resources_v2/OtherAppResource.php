<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class OtherAppResource extends JsonResource
{


 


    public function toArray($request)
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'android_url' => $this->android_url,
            'ios_url' => $this->ios_url,
            'icon' => getFile($this->icon),
        ];
    }
}
