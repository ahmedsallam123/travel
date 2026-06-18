<?php

namespace App\Services_v2\vendor;

use App\Enums\RoleEnum;
use App\Models\Vendor as ObjModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Services_v2\BaseService;
use Exception;

class VendorProfileService extends BaseService
{
    protected string $folder = 'vendor/profile';
    protected string $route = 'vendors';

    public function __construct(ObjModel $model)
    {
        parent::__construct($model);
    }


    public function myProfile()
    {
        $obj = auth()->guard('vendor')->user();
        return view($this->folder . '/profile', data: compact('obj'));
    }








    public function editProfile()
    {
        $vendor = auth()->guard("vendor")->id();
        $vendor = $this->model->find($vendor);
        return view($this->folder . '/editProfile', compact('vendor'));
    }

    public function updateProfile($data)
    {
        try {
            $id = auth()->guard("vendor")->user()->id;
            if ($data['password'] && $data['password'] != null) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            if ($this->updateData($id, $data)) {
                return response()->json(['status' => 200, "message" => trns("updated successfully"), "reloadPage" => 1]);
            } else {
                return response()->json(['status' => 405, "message" => trns("updated field")]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => 405, "message" => trns("updated field")]);
        }
    }
   
}
