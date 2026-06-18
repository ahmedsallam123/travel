<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return $this->store();
    }

    protected function store(): array
    {
        return [
            'canCancel'    => 'required',
            'loyalty_points'    => 'required',
            'point_value'  => 'required',
            'double_trip_discount'     => 'required',
            'development_mode'      => 'required',
            'app_mentainance'         => 'required',
            'android_app_version'    => 'required',
            'ios_app_version'       => 'required',
            'logo'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'loader'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'fav_icon'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'vat_modules' => ['required', 'array'],
            'vat_modules.*.module_id' => ['required', 'integer'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $requiredModules = [
                1 => trns('The Residence module VAT is required.'),
                2 => trns('The Transportation module VAT is required.'),
                3 => trns('The Restaurant module VAT is required.'),
                4 => trns('The Entertainment module VAT is required.'),
                6 => trns('The Suitcase module VAT is required.'),
            ];

            $moduleIds = collect($this->input('vat_modules'))->pluck('module_id')->all();

            foreach ($requiredModules as $id => $message) {
                if (!in_array($id, $moduleIds)) {
                    $validator->errors()->add('vat_modules', $message);
                }
            }
        });
    }



    public function messages()
    {
        return [
            'vat_modules.required' => 'حقل الضريبة مطلوب.',
            'vat_modules.array'    => 'حقل الضريبة يجب أن يكون مصفوفة.',
            'vat_modules.size'     => 'يجب إرسال عدد 5 ضريبات فقط.',
            'vat_modules.*.module_id.required' => 'كل عنصر يجب أن يحتوي على module_id.',
            'vat_modules.*.module_id.integer'  => 'module_id يجب أن يكون رقم صحيح.',
        ];
    }
}
