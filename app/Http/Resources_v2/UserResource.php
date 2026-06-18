<?php

namespace App\Http\Resources_v2;

use App\Models\GeneralSetting;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

    protected $isRegister;

    public function __construct($resource, $isRegister = null)
    {
        parent::__construct($resource);
        $this->isRegister = $isRegister;
    }
    public function toArray($request)
    {
        $point_value = GeneralSetting::where('key', 'point_value')->first()->value ?? 0;


        return [
            'id' => (int)$this->id,
            'name' => $this->name,
            'email' => $this->email,
            'notifications' => $this->notifications->count(),
            'phone' => $this->phone,
            'image' => $this->image !== null ? getFile($this->image) : getFileWithName($this->name),
            'is_google' => !is_null($this->email),
            'is_register' => $this->isRegister ?? false,
            'is_social' => $this->email === null ? 0 : (str_contains($this->email, '@gmail.com') ? 1 : 2),
            'code' => (int) $this->code,
            'points' => (int) $this->points,
            'point_value' => $point_value ?? 5,
            'money' => $this->points * ($point_value ?? 5),
            'token' => $this->bearer_token,
            'is_order_to_withdraw_point' => $this->withdrawPoint->where('type', 0)->isNotEmpty(),
            
        ];
    }
}
