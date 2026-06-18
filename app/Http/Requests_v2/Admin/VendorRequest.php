<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class VendorRequest extends FormRequest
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

            'name' => 'required',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|numeric|digits:11',
            'national_id' => 'required|numeric|digits:14|unique:vendors,national_id',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|image',
            'module_id' => 'required|exists:modules,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'nullable',
            'email' => 'nullable|email',
            'phone' => 'nullable|numeric|digits:11',
            'national_id' => 'nullable|numeric|digits:14|unique:vendors,national_id,' . $this->id,
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|image',
            'module_id' => 'nullable',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('name is required'),
            'email.required' => trns('email is required'),
            'email.unique' => trns('email is already in use'),
            'phone.required' => trns('phone is required'),
            'phone.numeric' => trns('phone must be a number'),
            'phone.digits' => trns('phone must be 11 digits'),
            'national_id.required' => trns('national_id_required'),
            'national_id.numeric' => trns('national_id must be a number'),
            'national_id.digits' => trns('national_id must be 14 digits'),
            'national_id.unique' => trns('national_id is already in use'),
            'password.required' => trns('password is required'),
            'password.min' => trns('password must be at least 6 characters'),
            'module_id.required' => trns('module_required'),
        ];
    }
}
