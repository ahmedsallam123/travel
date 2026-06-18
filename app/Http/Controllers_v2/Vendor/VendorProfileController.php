<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Vendor\VendorProfileRequest as ObjRequest;
use App\Models\Admin;
use App\Services_v2\vendor\VendorProfileService;
use Exception;
use Illuminate\Http\Request;

class VendorProfileController extends Controller
{

    public function __construct(protected VendorProfileService $objService) {}
    public function myProfile()
    {
        return $this->objService->myProfile();
    }
    // public function edit(Admin $admin)
    // {
    //     return $this->objService->edit($admin);
    // }
    public function editProfile()
    {
        return $this->objService->editProfile();
    }
    public function updateProfile(ObjRequest $request)
    {
        try {
            $data = $request->validated();
            // dd($data);
            return $this->objService->updateProfile($data);
        } catch (Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }
    // public function update(ObjRequest $request, $id)
    // {
    //     dd("asdf111");
    //     try{
    //         if($request->profile && $request->profile == 1){
    //             $id = auth()->guard("admin")->id();
    //         }
    //         $data = $request->validated();
    //         return $this->objService->update($id, $data);
    //     }catch(Exception $e){
    //         return response()->json(["status" => 405 , "message" => "updated filed "]);
    //     }

    // }


}//end class
