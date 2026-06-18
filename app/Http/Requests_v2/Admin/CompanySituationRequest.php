<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CompanySituationRequest extends FormRequest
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
            'company_id' => 'required',
            'city_id' => 'required',
            'name.ar' => 'required',
            'name.en' => 'required',
            'location' => 'required',
        ];
    }

    protected function update(): array
    {
        return [
            'company_id' => 'nullable',
            'city_id' => 'nullable',
            'name.ar' => 'nullable',
            'name.en' => 'nullable',
            'location' => 'nullable',
        ];
    }
}
