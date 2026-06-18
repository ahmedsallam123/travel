<?php

namespace App\Http\Requests\Admin;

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
            'name.ar' => 'required|unique:facilities,name',
            'name.en' => 'required|unique:facilities,name',
            'image' => 'required|image',
            'type' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'required|unique:facilities,name,' . $this->facility,
            'name.en' => 'required|unique:facilities,name,' . $this->facility,
            'image' => 'nullable|image',
            'type' => 'required',
        ];
    }
    public function messages()
    {
        return [
            'name.ar.required' => trns('the_Arabic_name_is_required'),
            'name.en.required' => trns('the_English_name_is_required'),
            'name.unique' => trns('facility_name_is_unique'),
            'image.required' => trns('image_is_required'),
            'image.image' => trns('image_is_image'),
            'type.required' => trns('facility_type_is_required'),
        ];
    }
}
