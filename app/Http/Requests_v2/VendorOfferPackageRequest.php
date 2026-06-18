<?php

namespace App\Http\Requests_v2;

use Illuminate\Foundation\Http\FormRequest;

class VendorOfferPackageRequest extends FormRequest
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
            'package_id ' => 'required',
            'vendor_id' => 'required',
            'price' => 'required|numeric|min:0',
            'from' => 'required|date',
            'to' => 'required|date|after_or_equal:from',
        ];
    }

    protected function update(): array
    {
        return [
            'vendor_id' => 'nullable',
            'package_id' => 'nullable',
            'price' => 'nullable|numeric|min:0',
            'from' => 'nullable|date',
            'to' => 'nullable|date|after_or_equal:from',
        ];
    }
    public function messages()
    {
        return [
            'package_id.required' => trns('Package is required'),
            'vendor_id.required' => trns('Vendor is required'),
            'price.required' => trns('Price is required'),
            'from.required' => trns('Start date is required'),
            'to.required' => trns('End date is required'),
            'to.after_or_equal' => trns('End date must be after or equal to start date'),
        ];
    }
}
