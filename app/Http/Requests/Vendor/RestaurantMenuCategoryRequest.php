<?php

namespace App\Http\Requests\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class RestaurantMenuCategoryRequest extends FormRequest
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
            'name.ar' => 'required|string',
            'name.en' => 'required|string',
            'restaurant_id' => 'required|exists:restaurants,id'

        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|string',
            'name.en' => 'nullable|string',
            'restaurant_id' => 'nullable|exists:restaurants,id'

        ];
    }

    public function messages(): array
    {
        return [
            'name.ar.required' => trns('Arabic name is required'),
            'name.en.required' => trns('English name is required'),
            'restaurant_id.required' => trns('restaurant is required'),
            'restaurant_id.exists' => trns('selected restaurant is invalid'),
        ];
    }
}
