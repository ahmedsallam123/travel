<?php

namespace App\Http\Requests\Vendor;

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

    public function messages(): array
    {
        return [
            'title.required' => trns('title is required'),
            'title.unique' => trns('title must be unique'),
            'image.required' => trns('image is required'),
            'image.image' => trns('file must be an image'),
            'image.mimes' => trns('image must be jpeg, png, jpg, gif, svg'),
            'description.required' => trns('description is required'),
            'price.required' => trns('price is required'),
            'price.numeric' => trns('price must be a number'),
            'restaurant_menu_category_id.required' => trns('category is required'),
            'restaurant_menu_category_id.exists' => trns('selected category is invalid'),
            'restaurant_id.required' => trns('restaurant is required'),
            'restaurant_id.exists' => trns('selected restaurant is invalid'),
        ];
    }
}
