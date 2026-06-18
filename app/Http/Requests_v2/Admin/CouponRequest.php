<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CouponRequest extends FormRequest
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
            'code' => 'required',
            'value' => 'required|numeric|max:100|min:0.01',
            'from' => 'required|date|before:to|after_or_equal:today',
            'to' => 'required|date|after_or_equal:from',
            'module_id' => 'required|exists:modules,id',
            'limit' => 'required|numeric',
        ];
    }

    protected function update(): array
    {
        return [
            'value' => 'required|numeric|max:100|min:0.01',
            'from' => 'required|date|before:to|after_or_equal:today',
            'to' => 'required|date|after:from',
            'module_id' => 'nullable',
            'limit' => 'required|numeric',
        ];
    }

    public function messages()
    {
        return [
            'value.required' => trns('value_is_required'),
            'from.required' => trns('from_is_required'),
            'from.date' => trns('from_must_be_a_valid_date'),
            'from.before' => trns('from_must_be_before_to'),
            'from.after_or_equal' => trns('from_must_be_today_or_after'),
            'to.required' => trns('to_is_required'),
            'to.date' => trns('to_must_be_a_valid_date'),
            'to.after' => trns('to_must_be_after_from'),
            'module_id.required' => trns('module_is_required'),
            'limit.required' => trns('limit_is_required'),
        ];
    }
}
