<?php

namespace App\Http\Requests_v2;

use Illuminate\Foundation\Http\FormRequest;

class OtherAppRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'android_url' => 'required|url|max:255',
            'ios_url' => 'required|url|max:255',
            'icon' => 'required|max:2048',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'nullable|string|max:255',
            'android_url' => 'nullable|url|max:255',
            'ios_url' => 'nullable|url|max:255',
            'icon' => 'nullable|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('name_required'),
            'name.string' => trns('name_string'),
            'name.max' => trns('name_max'),
            'android_url.required' => trns('android_url_required'),
            'android_url.url' => trns('android_url_url'),
            'ios_url.required' => trns('ios_url_required'),
            'ios_url.url' => trns('ios_url_url'),
            'icon.required' => trns('icon_required'),
            'icon.image' => trns('icon_image'),
            'icon.mimes' => trns('icon_mimes'),
            'icon.max' => trns('icon_max'),
            'status.boolean' => trns('status_boolean'),
        ];
    }
}
