<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\DoesNotExitsInRoomReservation;
use App\Rules\ExistsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class addRestaurantReservationRequest extends FormRequest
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
            'user_name' => 'required|string',
            'user_phone' => 'required',
            'date' => 'required|date|after_or_equal:today|date_format:Y-m-d',
            'client_count' => 'required|numeric|min:1',
            'restaurant_id' => 'required|numeric|exists:restaurants,id',
            'counts' => 'required_if:restaurant_menu_ids,!=,null|array',
            'counts.*' => 'required_if:restaurant_menu_ids,!=,null|numeric|min:1',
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
