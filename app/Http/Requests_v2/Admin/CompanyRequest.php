<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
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
            'name.ar' => 'required|string',
            'name.en' => 'required|string',
            'image' => 'required|image',
            'vendor_id' => 'required',
            'vat' => 'required|numeric|min:1|max:99',
            'rule' => 'required|string',
        ];
    }

    protected function update(): array
    {
        return [
            'location' => 'nullable',
            'name.ar' => 'nullable|string',
            'name.en' => 'nullable|string',
            'image' => 'nullable|image',
            'vendor_id' => 'nullable',
            'vat' => 'nullable|numeric|min:1|max:99',
            'rule' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'location.required' => trns('location_required'),
            'name.ar.required' => trns('name_ar_required'),
            'name.en.required' => trns('name_en_required'),
            'image.required' => trns('image_required'),
            'vendor_id.required' => trns('vendor_id_required'),
            'vat.required' => trns('vat_required'),
            'rule.required' => trns('rule_required'),
        ];
    }
}
