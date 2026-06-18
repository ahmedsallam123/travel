<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email' => 'required',
            'New_Password' => 'required',
        ];
    }



    public function messages(): array
    {
        return [
            'email.required' => trns('The email field is required.'),
            'New_Password.required' => trns('The password field is required.'),
        ];
    }
}
