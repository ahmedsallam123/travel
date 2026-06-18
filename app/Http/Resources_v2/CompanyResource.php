<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{

    public function toArray($request)
    {
        $coordinates = latAndLong($this->location);
        $latitude = $coordinates->latitude;
        $longitude = $coordinates->longitude;

        $is_offered   = method_exists($this->resource, 'is_offered') ? $this->resource->is_offered() : false;
        $offerDiscount = method_exists($this->resource, 'getOfferData') ? (float)$this->resource->getOfferData("discount") : 0;

        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'module_id' => (int)$this->module_id,
            'image' => getFile($this->image),
            'latitude' => $latitude,
            'longitude' => $longitude,
            "is_offered" => $is_offered,
            "offer_discount" => $offerDiscount,
            'rate' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Company')->avg('average') : 0,
            'users' => $this->rate->isNotEmpty() ? $this->rate->where('model_id', $this->id)->where('model_type', 'App\Models\Company')->count() : 0,
            'is_fav' => auth('api')->check() &&
                $this->fav && $this->fav->where('user_id', auth()->id())
                    ->where('model_id', (string)$this->id)
                    ->where('model_type', 'App\Models\Company')
                    ->isNotEmpty(),
        ];
    }
}
