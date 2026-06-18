<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
            'name.ar' => 'required|unique:restaurant_categories,name->ar',
            'name.en' => 'required|unique:restaurant_categories,name->en',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'required|unique:restaurant_categories,name->ar,' . $this->id,
            'name.en' => 'required|unique:restaurant_categories,name->en,' . $this->id,

        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('name.ar.required'),
            'name.en.required' => trns('name.en.required'),
            'name.ar.unique' => trns('name.ar.unique'),
            'name.en.unique' => trns('name.en.unique'),
        ];
    }
}
