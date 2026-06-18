<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class OfferRequest extends FormRequest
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
            'image' => 'required|image',
            'title.ar' => 'required|unique:offers,title->ar',
            'title.en' => 'required|unique:offers,title->en',
            'description.ar' => 'required',
            'description.en' => 'required',
            'from' => 'required|date|before:to',
            'to' => 'required|date|after:from',
            'discount' => 'required',
            'model_type' => 'required',
            'model_id' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'image' => 'nullable|image',
            'title.ar' => 'nullable|unique:offers,title->ar,' . $this->id,
            'title.en' => 'required|unique:offers,title->en,' . $this->id,
            'description.ar' => 'required',
            'description.en' => 'required',
            'from' => 'required|date|before:to',
            'to' => 'required|date|after:from',
            'discount' => 'required',
            'model_type' => 'required',
            'model_id' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'image.required' => trns('image_required'),
            'title.ar.required' => trns('name_title_required_ar'),
            'title.en.required' => trns('name_title_required_en'),
            'description.ar.required' => trns('name_description_required_ar'),
            'description.en.required' => trns('name_description_required_en'),
            'from.required' => trns('start_date_should_be_required'),
            'to.required' => trns('end_date_should_be_required'),
            'from.before' => trns('start_date_must_be_before_end_date'),
            'to.after' => trns('end_date_must_be_after_start_date'),
            'vendor_id.required' => trns('vendor_id_should_be_required'),
            'discount.required' => trns('discount_should_be_required'),
            'model_type.required' => trns('model_type_should_be_required'),
            'model_id.required' => trns('model_id_should_be_required'),

        ];
    }
}
