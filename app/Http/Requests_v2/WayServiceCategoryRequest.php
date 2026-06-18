<?php

namespace App\Http\Requests_v2;

use Illuminate\Foundation\Http\FormRequest;

class WayServiceCategoryRequest extends FormRequest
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

        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',

        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => 'يجب إدخال اسم الفئة باللغة العربية',
            'name.en.required' => 'يجب إدخال اسم الفئة باللغة الإنجليزية',
            'name.ar.string' => 'اسم الفئة باللغة العربية يجب أن يكون نصاً',
            'name.en.string' => 'اسم الفئة باللغة الإنجليزية يجب أن يكون نصاً',
            'name.ar.max' => 'اسم الفئة باللغة العربية يجب ألا يتجاوز 255 حرفاً',
            'name.en.max' => 'اسم الفئة باللغة الإنجليزية يجب ألا يتجاوز 255 حرفاً',
        ];
    }
}
