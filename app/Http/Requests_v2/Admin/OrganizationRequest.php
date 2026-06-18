<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationRequest extends FormRequest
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
            'location' => 'required',
            'name.ar' => 'required|string|unique:organizations,name->ar',
            'name.en' => 'required|string|unique:organizations,name->en',
            'phone' => 'required|string|unique:organizations,phone',
            'whatsapp' => 'required|string|unique:organizations,whatsapp',
            'about' => 'required|string',
            'logo' => 'image',
            'fileUpload' => 'array',
            'fileUpload.*' => 'nullable|image',
            'vendor_id' => 'required|exists:vendors,id',
            'way_id' => 'required|exists:ways,id',
            'rule' => 'nullable',
            'vat' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|string|unique:organizations,name->ar' . ($this->id ? ",{$this->id}" : ''),
            'name.en' => 'nullable|string|unique:organizations,name->en' . ($this->id ? ",{$this->id}" : ''),
            'phone' => 'nullable|string|unique:organizations,phone' . ($this->id ? ",{$this->id}" : ''),
            'whatsapp' => 'nullable|string|unique:organizations,whatsapp' . ($this->id ? ",{$this->id}" : ''),
            'about' => 'nullable|string',
            'logo' => 'nullable|image',
            'files' => 'array',
            'files.*' => 'nullable|image',
            'vendor_id' => 'nullable|exists:vendors,id',
            'way_id' => 'nullable|exists:ways,id',
            'rule' => 'nullable',
            'location' => 'required',
            'fileUpload' => 'array',
            'fileUpload.*' => 'nullable|image',
            'vat' => 'required',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        $nullableFields = ['rule'];
        foreach ($nullableFields as $field) {
            if (!$this->has($field)) {
                $validated[$field] = null;
            } else {
                $validated[$field] = $this->input($field);
            }
        }

        return $validated;
    }

    public function messages()
    {
        return [
            'location.required' => 'يجب إدخال موقع المنظمة',
            'name.ar.required' => 'يجب إدخال اسم المنظمة باللغة العربية',
            'name.en.required' => 'يجب إدخال اسم المنظمة باللغة الإنجليزية',
            'phone.required' => 'يجب إدخال رقم الهاتف للمنظمة',
            'whatsapp.required' => 'يجب إدخال رقم الواتساب للمنظمة',
            'about.required' => 'يجب إدخال وصف المنظمة',
            'logo.image' => 'يجب أن يكون الشعار صورة',
            'vendor_id.required' => 'يجب اختيار بائع للمنظمة',
            'way_id.required' => 'يجب اختيار وسيلة للمنظمة',
            'vat.required' => 'يجب إدخال قيمة الضريبة',
        ];
    }
}
