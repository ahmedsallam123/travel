<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Admin\UserService as ObjService;
use Illuminate\Http\Request;

class UserController extends Controller
{

    public function __construct(protected ObjService $objService) {}
    
    
    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function destroy($id)
    {
        try{
            return $this->objService->delete($id);
        }catch(\Exception $e){
            return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }

    }

    public function edit(User $user)
    {
        return $this->objService->edit($user, $user->id);
    }




    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request,'status');
    }



    public function deleteSelected(Request $request){
        return $this->objService->deleteSelected($request);
    }

}//end class
