<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SubServiceRequest extends FormRequest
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
            "title" => "required",
            "logo" => "required|image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "service_id" => "required|exists:services,id",
            "location" => "required|string",
            "phone" => ["required", "string"],
            "whatsapp" => "required|string",
            "about" => "required|array",
            "about.*" => "required|string",
            "fileUpload" => "nullable|array",
            "fileUpload.*" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",

        ];
    }

    protected function update(): array
    {
        return [
            "title" => "required",
            "logo" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            "service_id" => "required|exists:services,id",
            "location" => "required|string",
            "phone" => "required|string",
            "whatsapp" => "required|string",
            "about" => "required|array",
            "about.*" => "required|string",
            "fileUpload" => "nullable|array",
            "fileUpload.*" => "image|mimes:jpeg,png,jpg,gif,svg|max:2048",
            
        ];
    }

    public function messages()
    {
        return [
            'title.required' => trns('title_required'),
            'logo.required' => trns('logo_required'),
            'logo.image' => trns('logo_image'),
            'logo.max' => trns('logo_max'),
            'service_id.required' => trns('service_id_required'),
            'location.required' => trns('location_required'),
            'phone.required' => trns('phone_required'),
            'whatsapp.required' => trns('whatsapp_required'),
            'about.ar.required' => trns('about_ar_required'),
            'about.en.required' => trns('about_en_required'),
            'about.required' => trns('description_required'),
            
        ];
    }
}
