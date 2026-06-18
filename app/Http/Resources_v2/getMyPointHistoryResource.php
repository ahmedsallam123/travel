<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class getMyPointHistoryResource extends JsonResource
{

    public function toArray($request)
    {


        return [

            'id'=>(int)$this->id,
            'points'=>$this->points,
            'reference_table'=>$this->reference_table,
            'user_id'=>$this->user_id,
            'created_at'=>$this->created_at->translatedFormat('d F Y'),
        ];
    }
}
