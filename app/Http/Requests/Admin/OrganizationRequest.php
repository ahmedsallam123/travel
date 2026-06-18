<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OrganizationRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->isMethod(method: 'put')) {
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
            'vat' => 'required|numeric|min:0|max:100',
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
            'vat' => 'required|numeric|min:0|max:100',
        ];
    }


    public function messages()
    {
        return [
            'location.required' => trns('location field is required'),
            'name.ar.required' => trns('Arabic name is required'),
            'name.en.required' => trns('English name is required'),
            'phone.required' => trns('phone is required'),
            'whatsapp.required' => trns('whatsapp is required'),
            'about.required' => trns('description is required'),
            'logo.image' => trns('file must be an image'),
            'vendor_id.required' => trns('vendor is required'),
            'way_id.required' => trns('way_service_required'),
            'vat.required' => trns('vat is required'),
            'vat.max' => trns('vat must be less than 100'),
        ];
    }
}
