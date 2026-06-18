<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class FacilityRequest extends FormRequest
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
            'name' => 'required|unique:facilities,name',
            'image' => 'required|image',
            'type' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'nullable|unique:facilities,name,' . $this->facility,
            'image' => 'nullable|image',
            'type' => 'nullable',
        ];
    }
    public function messages()
    {
        return [
            'name.required' => trns('facility_name_is_required'),
            'name.unique' => trns('facility_name_is_unique'),
            'image.required' => trns('image_is_required'),
            'image.image' => trns('image_is_image'),
            'type.required' => trns('facility_type_is_required'),
        ];
    }
}
