<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RoomRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'name.ar' => 'required|string',
            'name.en' => 'required|string',
            'beds' => 'required|string',
            'price' => 'required|string',
            'lodge_id' => 'required|exists:lodges,id',
            'type' => 'required|in:0,1,2',
            'recommend_id' => 'nullable|exists:rooms,id',
            'facility_ids' => 'required|array',
            'facility_ids.*' => 'required|exists:facilities,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|string',
            'name.en' => 'nullable|string',
            'beds' => 'nullable|numeric|',
            'price' => 'nullable|string',
            'lodge_id' => 'nullable|exists:lodges,id',
            'type' => 'nullable|in:0,1,2',
            'recommend_id' => 'nullable|exists:rooms,id',
            'facility_ids' => 'nullable|array',
            'facility_ids.*' => 'nullable|exists:facilities,id',
        ];
    }



}
