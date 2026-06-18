<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class suitcaseRequest extends FormRequest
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
            'title.ar' => 'required',
            'title.en' => 'required',
            'description.ar' => 'required',
            'description.en' => 'required',
            'price' => 'required',
            'rule' => 'required',
            'subscriber_counts' => 'required|array',
            'subscriber_counts.*' => 'required|integer|min:1',
            'start_dates' => 'required|array',
            'start_dates.*' => 'required|date|after_or_equal:today',
            'discount' => 'numeric|min:0|max:100',
            'night_count' => 'required|integer|min:1',
        ];
    }


    protected function update(): array
    {
        return [
            'image' => 'nullable|image',
            'title.ar' => 'nullable|unique:offers,title->ar',
            'title.en' => 'required|unique:offers,title->en',
            'description.ar' => 'required',
            'trip_ids' => 'nullable|array',
            'trip_ids.*' => 'nullable|integer|exists:suitcaste_trip_dates,id',
            'description.en' => 'required',
            'subscriber_counts' => 'required|array',
            'subscriber_counts.*' => 'required|integer|min:1',
            'start_dates' => 'required|array',
            'start_dates.*' => 'required|date',
            'discount' => 'numeric|min:0|max:100',
            'night_count' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'rule' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'image.required' => trns('name_image_required'),
            'title.ar.required' => trns('name_title_required_ar'),
            'title.en.required' => trns('name_title_required_en'),
            'from.required' => trns('start_date_should_be_required'),
            'to.required' => trns('end_date_should_be_required'),
            'from.before' => trns('start_date_must_be_before_end_date'),
            'to.after' => trns('end_date_must_be_after_start_date'),
            'price.required' => trns('price_should_be_required'),
            'description.ar.required' => trns('description_ar_required'),
            'description.en.required' => trns('description_en_required'),
            'subscriber_counts.required' => trns('subscriber_counts_required'),
            'subscriber_counts.*.required' => trns('subscriber_count_required'),
            'subscriber_counts.*.integer' => trns('subscriber_count_integer'),
            'subscriber_counts.*.min' => trns('subscriber_count_min'),
            'start_dates.required' => trns('start_dates_required'),
            'start_dates.*.required' => trns('start_date_required'),
            'start_dates.*.date' => trns('start_date_date'),
            'start_dates.*.after_or_equal' => trns('start_date_after_or_equal_today'),
            'discount.min' => trns('discount_min'),
            'discount.max' => trns('discount_max'),
            'night_count.required' => trns('night_count_required'),
            'night_count.integer' => trns('night_count_integer'),
            'night_count.min' => trns('night_count_min'),
            'rule.required' => trns('rule_required'),
            'trip_ids.array' => trns('trip_ids_array'),
            'trip_ids.*.integer' => trns('trip_id_integer'),
            'trip_ids.*.exists' => trns('trip_id_exists'),
            'title.ar.unique' => trns('title_ar_unique'),
            'title.en.unique' => trns('title_en_unique'),
            'image.image' => trns('image_image'),
            'image.mimes' => trns('image_mimes'),   
        ];
    }
}
