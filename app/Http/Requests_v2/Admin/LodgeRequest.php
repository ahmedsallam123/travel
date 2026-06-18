<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LodgeRequest extends FormRequest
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
            'name.ar' => 'required|unique:lodges,name',
            'name.en' => 'required|unique:lodges,name',
            'about.ar' => 'required',
            'about.en' => 'required',
            'stars' => 'required|numeric',
            'place_id' => 'required|exists:places,id',
            'city_id' => 'required|exists:cities,id',
            'vendor_id' => 'required|exists:vendors,id',
            'vat' => 'required|numeric|max:99',
            'location' => 'required',
            'fileUpload' => 'required|array',
            'fileUpload.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
            'facility_ids' => 'required|array',
            'facility_ids.*' => 'required|exists:facilities,id',
        ];
    }

    protected function update(): array
    {
        return [
            'name.ar' => 'nullable|unique:lodges,name' . $this->lodges,
            'name.en' => 'nullable|unique:lodges,name' . $this->lodges,
            'about.ar' => 'nullable',
            'about.en' => 'nullable',
            'stars' => 'nullable',
            'place_id' => 'nullable',
            'city_id' => 'nullable',
            'vendor_id' => 'nullable',
            'vat' => 'nullable|numeric|max:99',
            'location' => 'nullable',
            'fileUpload' => 'nullable|array',
            'fileUpload.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp',
            'deletedFiles' => 'nullable|array',
            'deletedFiles.*' => 'nullable',
            'facility_ids' => 'nullable|array',
            'facility_ids.*' => 'nullable|exists:facilities,id',

        ];
    }

    public function messages()
    {
        return [
            'name.ar.required' => trns('name_ar_is_required'),
            'name.en.required' => trns('name_en_is_required'),
            'about.ar.required' => trns('about_ar_is_required'),
            'about.en.required' => trns('about_en_is_required'),
            'stars.required' => trns('stars_is_required'),
            'place_id.required' => trns('place_id_is_required'),
            'city_id.required' => trns('city_id_is_required'),
            'vendor_id.required' => trns('vendor_id_is_required'),
            'vat.required' => trns('vat_is_required'),
            'location.required' => trns('location_is_required'),
            'fileUpload.required' => trns('fileUpload_is_required'),
            'facility_ids.required' => trns('facility_ids_is_required'),
        ];
    }
}
