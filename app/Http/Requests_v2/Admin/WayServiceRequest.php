<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class WayServiceRequest extends FormRequest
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
            'price' => 'required|numeric',
            'way_service_category_id' => 'required',
            'organization_id' => 'required|exists:organizations,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|string|max:255',
            'name.en' => 'nullable|string|max:255',
            'price' => 'nullable|numeric',
            'way_service_category_id' => 'required',
            'organization_id' => 'nullable|exists:organizations,id',
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => 'يجب إدخال اسم الخدمة باللغة العربية',
            'name.en.required' => 'يجب إدخال اسم الخدمة باللغة الإنجليزية',
            'price.required' => 'يجب إدخال سعر الخدمة',
            'way_service_category_id.required' => 'يجب اختيار فئة الخدمة',
            'organization_id.required' => 'يجب اختيار المنظمة المرتبطة بالخدمة',
        ];
    }
}
