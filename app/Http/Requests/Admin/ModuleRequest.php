<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ModuleRequest extends FormRequest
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
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
            'type'    => 'required|integer|in:0,1,2,3,4',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'type'    => 'required|integer|in:0,1,2,3,4',
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('name_ar_is_required'),
            'name.en.required' => trns('name_en_is_required'),
            'name.ar.string' => trns('name_ar_string'),
            'name.en.string' => trns('name_en_string'),
            'name.ar.max' => trns('name_ar_max_length'),
            'name.en.max' => trns('name_en_max_length'),
            'image.required' => trns('image_is_required'),
            'image.image' => trns('image_is_image'),
            'image.mimes' => trns('image_mimes'),
        ];
    }
}
