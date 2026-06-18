<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BusTimeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        if ($this->isMethod('put')) {
            return $this->update();
        } else {
            return $this->store();
        }
    }

    protected function store(): array
    {
        return [
            'from_time' => 'required|array',
            'from_time.*' => 'required|string|date_format:H:i',
            'to_time' => 'required|array',
            'to_time.*' => 'required|string|date_format:H:i',
            'from_day' => 'required|array',
            'from_day.*' => 'required|string',
            'to_day' => 'required|array',
            'to_day.*' => 'required|string',
            'price' => 'required|array',
            'price.*' => 'integer',
            'from_company_situation_id' => 'required|array',
            'from_company_situation_id.*' => 'required|exists:company_situations,id',
            'to_company_situation_id' => 'required|array',
            'to_company_situation_id.*' => 'required|exists:company_situations,id',
        ];
    }

    protected function update(): array
    {
        return [
            'from_time' => 'required|date_format:H:i:s',
            'to_time' => 'required|date_format:H:i:s',
            'from_day' => 'required',
            'to_day' => 'required',
            'price' => 'required',
            'from_company_situation_id' => 'required|exists:company_situations,id',
            'to_company_situation_id' => 'required|exists:company_situations,id',
        ];
    }
}
