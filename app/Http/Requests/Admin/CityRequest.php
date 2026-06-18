<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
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
            'name.ar' => 'required|unique:cities,name->ar',
            'name.en' => 'required|unique:cities,name->en',
            'country_id' => 'required',
            'location' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|unique:cities,name->ar,' . $this->city,
            'name.en' => 'nullable|unique:cities,name->en,' . $this->city,
            'country_id' => 'nullable',
            'location' => 'nullable',
        ];
    }


    public function messages()
    {
        return [
            'name.ar.required' => trns('name_ar_is_required'),
            'name.en.required' => trns('name_en_is_required'),
            'location.required' => trns('location_is_required'),
            'name.ar.unique' => trns('name_ar_unique'),
            'name.en.unique' => trns('name_en_unique'),
            'country_id.required' => trns('country_is_required'),
            'country_id.exists' => trns('country_not_found'),
        ];
    }
}
