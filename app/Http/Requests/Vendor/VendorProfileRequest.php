<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class VendorProfileRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'name' => 'required',
            'email' => [
                    'required',
                    'email',
                    Rule::unique('vendors', 'email')->ignore(auth()->guard('vendor')->user()->id),
                ],
            'password' => 'nullable|min:6|confirmed',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => trns('name is required'),
            'email.required' => trns('email is required'),
            'email.email' => trns('email must be valid'),
            'email.unique' => trns('email must be unique'),
            'password.min' => trns('password must be at least :min characters'),
            'password.confirmed' => trns('password confirmation does not match'),
        ];
    }
}
