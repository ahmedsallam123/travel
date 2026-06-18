<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BusModelRequest extends FormRequest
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
            'chairs' => 'required|integer',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|string',
            'name.en' => 'nullable|string',
            'chairs' => 'nullable|integer',
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('name_ar_required')  ,
            'name.en.required' => trns('name_en_required'),
            'name.ar.string' => trns('name_ar_string'),
            'name.en.string' => trns('name_en_string'),
            'chairs.required' => trns('chairs_required'),
            'chairs.integer' => trns('chairs_integer'),
        ];
    }
}
