<?php

namespace App\Http\Requests_v2\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class MenuRestaurantRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->method() == 'PUT') {
            return [
                'title' => 'required|max:255|unique:restaurant_menus,title,' . $this->id,
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'description' => 'required|string|max:255',
                'price' => 'required|numeric',
                "discount" => "nullable|numeric",
                'restaurant_menu_category_id' => 'required|exists:restaurant_menu_categories,id',
                'restaurant_id' => 'required|exists:restaurants,id',
            ];
        }else{
            return [
                'title' => 'required|max:255|unique:restaurant_menus,title,' . $this->id,
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'description' => 'required|string|max:255',
                'price' => 'required|numeric',
                "discount" => "nullable|numeric",
                'restaurant_menu_category_id' => 'required|exists:restaurant_menu_categories,id',
                'restaurant_id' => 'required|exists:restaurants,id',
            ];
        }
    }
}
