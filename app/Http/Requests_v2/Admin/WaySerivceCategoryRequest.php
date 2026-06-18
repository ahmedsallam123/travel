<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WaySerivceCategoryRequest extends FormRequest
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

        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable',
            'name.en' => 'nullable',

        ];
    }
    public function messages()
    {
        return [
            'name.ar.required' => 'يجب إدخال اسم الفئة باللغة العربية',
            'name.en.required' => 'يجب إدخال اسم الفئة باللغة الإنجليزية',
        ];
    }
}
