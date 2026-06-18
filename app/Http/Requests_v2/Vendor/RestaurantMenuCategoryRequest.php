<?php

namespace App\Http\Requests_v2\Vendor;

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
}
