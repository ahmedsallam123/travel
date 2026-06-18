<?php

namespace App\Http\Requests_v2\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LodgeRuleRequest extends FormRequest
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
            'lodge_id'=>'required|exists:lodges,id',
            'check_in_from'=>'required',
            'check_in_to'=>'required',
            'check_out_from'=>'required',
            'check_out_to'=>'required',
            'rule'=>'required|string',
        ];
    }

    protected function update(): array
    {
        return [
            'lodge_id'=>'nullable|exists:lodges,id',
            'check_in_from'=>'nullable',
            'check_in_to'=>'nullable',
            'check_out_from'=>'nullable',
            'check_out_to'=>'nullable',
            'rule'=>'nullable|string',
        ];
    }
}
