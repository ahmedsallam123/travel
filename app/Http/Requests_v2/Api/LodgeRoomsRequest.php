<?php

namespace App\Http\Requests_v2\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class LodgeRoomsRequest extends FormRequest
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
        $today = now()->format('Y-m-d');

        return [
            'lodge_id' => ['required', 'exists:lodges,id'],
            'fromDay' => ['required', 'date_format:Y-m-d'],
            'guest' => ['required', 'integer', 'min:1'],
            'toDay' => ['required', 'date_format:Y-m-d'],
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
