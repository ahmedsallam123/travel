<?php

namespace App\Http\Resources_v2;

use App\Models\Company;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class OfferResource extends JsonResource
{

    public function toArray($request)
    {

        $modelType = Str::lower(class_basename($this->model_type));

        $data = [
            'id' => (int) $this->id,
            'title' => $this->title,
            'discount' => (int) $this->discount,
            'image' => getFile($this->image),
            'description' => $this->description,
            'from' => $this->from,
            'to' => $this->to,
            'model_type' => Str::lower(class_basename($this->model_type)),
            'model_id' => (int) $this->model_id,
        ];

        if ($modelType == 'company') {
            $company = Company::find($this->model_id);
            $data['model_id'] = $company ? (int) $company->id : null;
            $data['company'] = $company ? new CompanyResource($company) : null;
        }

        return $data;
    }
}
