<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CarRequest extends FormRequest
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
            'car_model_id' => 'required|exists:car_models,id',
            'company_id' => 'required|exists:companies,id',
            'plate_number' => 'required|string|unique:cars,plate_number',
            'code' => 'nullable',
            'price_per_day' => 'nullable|numeric',
            'price_per_day_foreign' => 'nullable|numeric'
            
        ];
    }

    protected function update(): array
    {
        return [
            'car_model_id' => 'nullable|exists:car_models,id',
            'company_id' => 'nullable|exists:companies,id',
            'plate_number' => 'nullable|string|unique:cars,plate_number,' . $this->car,
            'code' => 'nullable',
            'price_per_day' => 'nullable|numeric',
            'price_per_day_foreign' => 'nullable|numeric',
        ];
    }

    public function messages()
    {
        return [
            'car_model_id.required' => trns('The car model field is required.'),
            'car_model_id.exists' => trns('The selected car model is invalid.'),
            'company_id.required' => trns('The company field is required.'),
            'company_id.exists' => trns('The selected company is invalid.'),
            'plate_number.required' => trns('The plate number field is required.'),
            'plate_number.unique' => trns('The plate number has already been taken.'),
        ];
    }
}
