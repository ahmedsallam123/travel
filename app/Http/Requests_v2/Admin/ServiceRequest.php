<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
            'title.ar' => 'required',
            'title.en' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }

    protected function update(): array
    {
        return [
            'title' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg',
        ];
    }

    public function messages()
    {
        return [
            'title.ar.required' =>trns('title_ar_required'),
            'title.en.required' => trns('title_en_required'),
            'image.required' => trns('image_required'),
            'image.image' => trns('image_image'),
        ];
    }
}
