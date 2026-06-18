<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class checkLoyaltyPointsRequest extends FormRequest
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
            'code' => ['required', 'exists:users,code'],

        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (auth('api')->check() && auth('api')->user()->code == $this->input('code') || auth('api')->user()->parent_code !== null) {
                $validator->errors()->add('code', trns('The code must not be Your code or you have already used one'));
            }
        });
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
