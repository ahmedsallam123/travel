<?php

namespace App\Http\Requests\Admin;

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
            'code' => 'required|unique:coupons,code',
            'value' => 'required|numeric|max:100|min:0.01',
            'from' => 'required|date|after_or_equal:today',
            'to' => 'required|date|after_or_equal:from',
            'module_id' => 'required|exists:modules,id',
            'limit' => 'required|numeric|min:1',
        ];
    }

    protected function update(): array
    {
        return [
            'code' => 'required|unique:coupons,code,' . $this->coupon,
            'value' => 'required|numeric|max:100|min:0.01',
            'from' => 'required|date|after_or_equal:today',
            'to' => 'required|date|after_or_equal:from',
            'module_id' => 'required|exists:modules,id',
            'limit' => 'required|numeric|min:1',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => trns('code_is_required'),
            'code.unique' => trns('code_is_already_exists'),
            'value.required' => trns('value_is_required'),
            'value.numeric' => trns('value_must_be_numeric'),
            'value.max' => trns('value_may_not_be_greater_than_100'),
            'value.min' => trns('value_must_be_at_least_0_01'),
            'from.required' => trns('from_is_required'),
            'from.date' => trns('from_must_be_a_valid_date'),
            'from.after_or_equal' => trns('from_must_be_today_or_after'),
            'to.required' => trns('to_is_required'),
            'to.date' => trns('to_must_be_a_valid_date'),
            'to.after_or_equal' => trns('to_must_be_after_or_equal_to_from'),
            'module_id.required' => trns('module_is_required'),
            'module_id.exists' => trns('selected_module_is_invalid'),
            'limit.required' => trns('limit_is_required'),
            'limit.numeric' => trns('limit_must_be_numeric'),
            'limit.min' => trns('limit_must_be_at_least_1'),
        ];
    }
}
