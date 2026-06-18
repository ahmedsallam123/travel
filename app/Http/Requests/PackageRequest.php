<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PackageRequest extends FormRequest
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
            'offer_count' => 'required|integer|min:1',
            'price' => 'required|integer|min:1',
            'discount' => 'nullable|integer|min:0',
            'period' => 'required|integer|min:1',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'offer_count' => 'required|integer|min:1',
            'price' => 'required|integer|min:1',
            'discount' => 'required|integer|min:0|max:100',
            'period' => 'required|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('the_Arabic_name_is_required'),
            'name.en.required' => trns('the_English_name_is_required'),
            'offer_count.required' => trns('the_offer_count_is_required'),
            'offer_count.min' => trns('the_offer_count_must_be_at_least_1'),
            'price.required' => trns('price.required'),
            'period.required' => trns('period.required'),
            'discount.min' => trns('discount.min'),
            'price.min' => trns('price.min'),
            'discount.max' => trns('discount.max'),
            'name.ar.string' => trns('name.ar.string'),
            'name.en.string' => trns('name.en.string'),
            'name.ar.max' => trns('name.ar.max'),
            'name.en.max' => trns('name.en.max'),
            'offer_count.integer' => trns('offer_count.integer'),
            'price.integer' => trns('price.integer'),
            'discount.integer' => trns('discount.integer'),
            'period.integer' => trns('period.integer'),
            'period.min' => trns('period.min'),
        ];
    }
}
