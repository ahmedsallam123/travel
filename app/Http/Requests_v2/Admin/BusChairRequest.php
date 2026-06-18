<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BusChairRequest extends FormRequest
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
            'bus_id' => 'required',
            'number' => 'required|integer|unique:bus_chairs,number,' . $this->bus_chair_id . ',id,bus_id,' . $this->bus_id ,
        ];
    }

    protected function update(): array
    {
        return [
            'bus_id' => 'nullable',
            'number' => 'nullable|integer|unique:bus_chairs,number,' . $this->bus_chair_id . ',id,bus_id,' . $this->bus_id . '|between:1,3',
        ];
    }

    public function messages()
    {
        return [
            'bus_id.required' => 'يجب ادخال رقم الباص',
            'number.required' => 'يجب ادخال رقم المقعد',
            'number.integer' => 'رقم المقعد يجب أن يكون رقماً صحيحاً',
            'number.unique' => 'رقم المقعد مستخدم من قبل في هذا الباص',
            'number.between' => 'رقم المقعد يجب أن يكون بين 1 و 3',
        ];
    }
}
