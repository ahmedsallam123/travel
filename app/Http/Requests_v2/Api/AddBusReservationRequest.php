<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\DoesNotExitsInRoomReservation;
use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class AddBusReservationRequest extends FormRequest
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
            'departure_bus_time_id' => ['required', 'exists:bus_times,id', 'different:return_bus_time_id'],
            'departure_date' => ['required', 'date_format:Y-m-d'],
            'departure_guests' => ['required', 'numeric', 'min:1'],
            'is_departure' => ['required', 'boolean'],
            'return_date' => ['required_if:is_departure,1', 'date_format:Y-m-d'],
            'return_bus_time_id' => ['required_if:is_departure,1', 'exists:bus_times,id', 'different:departure_bus_time_id'],
            'return_guests' => ['required_if:is_departure,1', 'numeric', 'min:1'],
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
