<?php

namespace App\Http\Requests_v2\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LoginRequest extends FormRequest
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

        return [
            'email' => 'required_without:phone|email|exists:user_mails,mail',
            'phone' => 'required_without:email|string|exists:user_mails,phone',
            'password' => 'required|string|min:8',
        ];
    }



    protected function failedValidation(Validator $validator)
    {
        $allErrors = collect($validator->errors()->all())->implode(', ');

        throw new HttpResponseException(
            response()->json([
                'msg' => $allErrors ?: trns('Validation_error'),
                'data' => null,
                'status' => 422
            ], 422)
        );
    }


}
