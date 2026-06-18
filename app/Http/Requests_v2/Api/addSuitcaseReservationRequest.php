<?php

namespace App\Http\Requests_v2\Api;

use App\Models\SuitcasteTripDate;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class addSuitcaseReservationRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        return [
            'suitcase_trip_date_id' => 'required|exists:suitcaste_trip_dates,id',
            'guests' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) {
                    $tripDateId = $this->input('suitcase_trip_date_id');
                    $subscriberCount = SuitcasteTripDate::where('id', $tripDateId)->value('subscriber_count');
                    if ($subscriberCount !== null && $value > $subscriberCount) {
                        $fail('The number of guests may not be greater than the subscriber count for the selected trip date.');
                    }
                },
            ],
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
