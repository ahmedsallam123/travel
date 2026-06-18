<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\AdminRequest as ObjRequest;
use App\Models\Admin;
use App\Services_v2\Admin\AdminService as ObjService;
use Exception;
use Illuminate\Http\Request;

class AdminController extends Controller
{

    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function destroy($id)
    {
        try {
            return $this->objService->delete($id);
        } catch (Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }

    public function myProfile()
    {
        return $this->objService->myProfile();
    }

    public function create()
    {
        try {
            return $this->objService->create();
        } catch (Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }

    public function store(ObjRequest $request)
    {
        try {
            $data = $request->validated();
            return $this->objService->store($data);
        } catch (Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }

    public function edit(Admin $admin)
    {
        return $this->objService->edit($admin);
    }

    public function editProfile()
    {
        return $this->objService->editProfile();
    }

    public function updateProfile(Request $request)
    {
        try {
            $data = $request->all();
            return $this->objService->updateProfile($data);
        } catch (Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }
    public function update(ObjRequest $request, $id)
    {
        try {
            if ($request->profile && $request->profile == 1) {
                $id = auth()->guard("admin")->id();
            }
            $data = $request->validated();
            $data['image'] = $request->file('image') ? $this->objService->handleFile($request->file('image'), 'Admin') : null;
            return $this->objService->update($id, $data);
        } catch (Exception $e) {
            return response()->json(["status" => 405, "message" => "updated filed "]);
        }
    }
    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request, 'status');
    }



    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }
}//end class
