<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WayRequest extends FormRequest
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
            'name.ar' => 'required',
            'name.en' => 'required',
            'image' => 'required|image',
            'module_id' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable',
            'name.en' => 'nullable',
            'image' => 'nullable|image',

        ];
    }
    public function messages()
    {
        return [
            'name.ar.required' => trns('name_ar_required'),
            'name.en.required' => trns('name_en_required'),
            'image.required' => trns('image_required'),
            'module_id.required' => trns('module_id_required'),
        ];
    }
}
