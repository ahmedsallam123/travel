<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        if (request()->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'name' => 'required',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
        ];
    }

    protected function update(): array
    {
        return [
            'image' => 'nullable',
            'name' => 'required',
            'email' => 'required|email|unique:admins,email,' . $this->id,
            'password' => 'nullable|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
        ];
    }

    public function messages()
    {
        return [
            'image.mimes' => trns('image must be jpeg, png, jpg, gif, svg'),
            'name.required' => trns('name is required'),
            'email.required' => trns('email is required'),
            'email.unique' => trns('email is already in use'),
            'password.required' => trns('password is required'),
            'password.min' => trns('password must be at least :min characters'),
        ];
    }
}
