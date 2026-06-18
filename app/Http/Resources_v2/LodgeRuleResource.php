<?php

namespace App\Http\Resources_v2;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class LodgeRuleResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'lodge_id' => (int) $this->lodge_id,
            'check_in' => Carbon::parse($this->check_in_from)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') . ' - ' . Carbon::parse($this->check_in_to)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'check_out' => Carbon::parse($this->check_out_from)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') . ' - ' . Carbon::parse($this->check_out_to)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'rule' => $this->rule,


        ];
    }
}
