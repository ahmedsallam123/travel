<?php

namespace App\Http\Requests\Api;

use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class CheckOtpRequest extends FormRequest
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
            'otp' => 'required|numeric|exists:phones,otp',
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', new ExistsAndRelatedToUser('phone')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'code' => ['nullable', 'exists:users,code'],

        ];
    }



    protected function failedValidation(Validator $validator)
    {
        $allErrors = collect($validator->errors()->all())->implode(', ');

        throw new HttpResponseException(
            response()->json([
                'msg' => $allErrors,
                'status' => 422
            ], 422)
        );
    }
}
