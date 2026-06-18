<?php

namespace App\Http\Requests_v2;

use Illuminate\Foundation\Http\FormRequest;

class PaymentMethodRequest extends FormRequest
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
            'name' => 'required|unique:payment_methods,name|string|max:255',
            'need' => 'required|boolean',

        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required|string|max:255|unique:payment_methods,name,' . $this->id,
            'need' => 'required|boolean',

        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('name_is_required'),
            'name.unique' => trns('name_unique'),
            'name.string' => trns('name_string'),
            'name.max' => trns('name_max_length'),
            'need.required' => trns('need_is_required'),
            'need.boolean' => trns('need_boolean'),
        ];
    }
}
