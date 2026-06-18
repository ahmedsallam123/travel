<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class BaseOrganizationResource extends JsonResource
{

    public function toArray($request)

    
    {

        $is_offered   = method_exists($this->resource, 'is_offered') ? $this->resource->is_offered() : false;
        
        $offerDiscount = method_exists($this->resource, 'getOfferData') ? (float)$this->resource->getOfferData("discount") : 0;


        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'logo' => getFile($this->logo),
            'rate' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Organization')->avg('average') : 0,
            'users' => $this->rate ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Organization')->count() : 0,
            'is_offered'            => $is_offered,
            'offer_discount'        => $offerDiscount,
            'is_fav'=> auth('api')->check() && $this->fav && $this->fav->where('user_id', auth('api')->id())
                    ->where('model_id', $this->id)
                    ->where('model_type', 'App\Models\Organization')
                    ->first(),


        ];
    }
}
