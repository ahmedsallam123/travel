<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BusRequest extends FormRequest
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
            'bus_model_id' => 'required|exists:bus_models,id',
            'company_id' => 'required|exists:companies,id',
            'plate_number' => 'required|string|unique:buses,plate_number',
            'code' => 'nullable'
        ];
    }

    protected function update(): array
    {

        return [
            'bus_model_id' => 'nullable|exists:bus_models,id',
            'company_id' => 'nullable|exists:companies,id',
            'plate_number' => 'nullable|string|unique:buses,plate_number,' . $this->bus,
            'code' => 'nullable'
        ];
    }
}
