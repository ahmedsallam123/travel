<?php

namespace App\Http\Resources_v2;

use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResourece extends JsonResource
{

    public function toArray($request)
    {

        return [
            'id' => $this->id,
            'title' => $this->title,
            'seen' => (string)$this->seen,
            'body' => $this->body,
            'module_id' => (string)$this->module_id,
            'reference_id' => (string)$this->reference_id,
            'reference_table' => $this->reference_table,
            'created_at' => Carbon::parse($this->created_at)->locale(app()->getLocale() == 'ar' ? 'ar' : 'en')->isoFormat('Y MMMM D'),
        ];
    }
}
