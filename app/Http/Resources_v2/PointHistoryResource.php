<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class PointHistoryResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => (int)$this->id,
            'points' => $this->points,
            'reference_table' => str_contains($this->reference_table, 'withdraw') ? 'withdraw' : $this->reference_table,
            'payment_method' => str_contains($this->reference_table, 'withdraw') ? substr(strstr($this->reference_table, '_'), 1) : null,
            'created_at' => $this->created_at->translatedFormat('d F Y'),


        ];
    }
}
