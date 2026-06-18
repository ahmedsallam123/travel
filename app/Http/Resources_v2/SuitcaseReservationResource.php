<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class SuitcaseReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $vat =$this->total_price_after_vat - $this->total_price;
        return [
            'id' => (int)$this->id,
            'night_count' => (int)$this->suitcaseTripDate->suitcase->night_count,
            'total_price' => (int)$this->total_price,
            'vat' => (int)$vat,
            'total_price_after_vat' => (int)$this->total_price_after_vat,

        ];
    }
}
