<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class PaymentMethodResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => (int)$this->id,
            'name' => $this->name,
             'need'=> $this->need,
            'dev'=>'0 for phone for wallet and 1 for ipan for bank account'


        ];
    }
}
