<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\DoesNotExitsInRoomReservation;
use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddRateRequest extends FormRequest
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
            'module_id' => ['required', 'exists:modules,id'],
            'comment' => ['required_if:module_id,3', 'string'],
            'id' => ['required'],
            'reservation_id' => ['required'],
            'rates' => ['required', 'array'],
            'rates.*' => ['required', 'numeric', 'min:1', 'max:5'],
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
