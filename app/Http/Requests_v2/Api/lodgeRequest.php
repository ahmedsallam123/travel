<?php

namespace App\Http\Requests_v2\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use App\Rules\DoesNotExist;
use Illuminate\Validation\Rule;


class lodgeRequest extends FormRequest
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
            'place_id' => 'required|exists:places,id',
            'filter' => 'nullable|string|in:highestRate,lowestRate,highestPrice,lowestPrice,nearestDistance',
            'lat' => 'required_if:filter,nearestDistance|numeric',
            'long' => 'required_if:filter,nearestDistance|numeric',
            'stars' => 'nullable|array|in:1,2,3,4,5',
            'facility_id' => 'nullable|array',
            'facility_id.*' => [
                'required',
                Rule::exists('model_facilities', 'facility_id')->where(function ($query) {
                    $query->where('model_type', 'App\Models\Lodge');
                }),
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
