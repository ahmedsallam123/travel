<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RestaurantRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->isMethod('put') ? $this->update() : $this->store();
    }

    protected function store(): array
    {
        return [
            'name' => 'required|unique:restaurants,name',
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'media' => 'nullable|array',
            'media.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'about' => 'required|string|max:5000',
            'location' => 'required|string|max:500',
            'restaurant_category_id' => 'required|exists:restaurant_categories,id',
            'vendor_id' => 'required|exists:vendors,id',
            "has_menu" => "required",
            "vat" => "required",
            "rule" => "required",
        ];
    }

    protected function update(): array
    {
        return [
            'name' => 'required',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Logo is optional in updates
            'about' => 'required|max:5000',
            'location' => 'required|max:500',
            'restaurant_category_id' => 'required|exists:restaurant_categories,id',
            'vendor_id' => 'required|exists:vendors,id',
            "has_menu" => "required",
            "vat" => "required",
            "rule" => "required",
            'media' => 'nullable|array',
            'media.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'name.required' => trns('name_required'),
            'name.unique' => trns('name_unique'),
            'logo.required' => trns('logo_required'),
            'logo.image' => trns('logo_image'),
            'logo.mimes' => trns('logo_mimes'),
            'logo.max' => trns('logo_max'),
            'about.required' => trns('about_required'),
            'location.required' => trns('location_required'),
            'restaurant_category_id.required' => trns('restaurant_category_id_required'),
            'vendor_id.required' => trns('vendor_id_required'),
            'vat.required' => trns('vat_required'),
            'rule.required' => trns('rule_required'),
        ];
    }
}
