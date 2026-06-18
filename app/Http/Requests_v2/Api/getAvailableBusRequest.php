<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\DoesNotExitsInRoomReservation;
use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class getAvailableBusRequest extends FormRequest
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
            'company_id' => ['required', 'exists:companies,id'],
            'departure_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:today'],
            'return_date' => ['required_if:is_departure,1', 'date', 'date_format:Y-m-d', 'after_or_equal:departure_date'],
            'from_company_situation_id' => ['required', 'exists:company_situations,id'],
            'to_company_situation_id' => ['required', 'exists:company_situations,id'],
            'departure_guests' => ['required', 'numeric'],
            'return_guests' => ['required_if:is_departure,1', 'numeric', 'min:1'],
            'is_departure' => ['required', 'boolean', 'min:1'],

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
