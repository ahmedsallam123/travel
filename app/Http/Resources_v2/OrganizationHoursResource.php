<?php

namespace App\Http\Resources_v2;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationHoursResource extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => (int)$this->id,
            'fromDay' => $this->fromDay,
            'toDay' => $this->toDay,
           'from' => $this->from && Carbon::hasFormat($this->from, 'H:i:s') ? Carbon::parse($this->from)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') : null,
            'to' => $this->to && Carbon::hasFormat($this->to, 'H:i:s') ? Carbon::parse($this->to)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') : null,






        ];
    }
}
