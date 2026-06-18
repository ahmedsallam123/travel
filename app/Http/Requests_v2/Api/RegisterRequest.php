<?php

namespace App\Http\Requests_v2\Api;

use App\Rules\DoesNotExist;
use App\Rules\ExistsAndRelatedToUser;
use App\Rules\MailExitsAndRelatedToUser;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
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
            'email' => ['required', 'email', new MailExitsAndRelatedToUser("mail")],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone' => ['required', 'string', new MailExitsAndRelatedToUser("phone")],
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        $allErrors = collect($validator->errors()->all())->implode(', ');
        throw new HttpResponseException(
            response()->json([
                'data' => null,
                'msg' => $allErrors,
                'status' => 422
            ], 422)
        );
    }
}
