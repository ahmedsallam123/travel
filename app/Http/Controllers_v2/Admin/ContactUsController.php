<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\ContactUsRequest as ObjRequest;
use App\Models\ContactUs as ObjModel;
use App\Services_v2\Admin\ContactUsService as ObjService;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function create()
    {
        try{
            return $this->objService->create();
        }catch(\Exception $e){
            return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }
    }

    public function store(ObjRequest $data)
    {
        try{
            $data = $data->validated();
            return $this->objService->store($data);
        }catch(\Exception $e){
            return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }
    }

    public function edit(ObjModel $model)
    {
        return $this->objService->edit($model);
    }

    public function update(ObjRequest $request, $id)
    {
        try{
            $data = $request->validated();
            return $this->objService->update($data, $id);
        }catch(\Exception $e){
            return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }
    }

    public function destroy($id)
    {
        try{
            return $this->objService->delete($id);
        }catch(\Exception $e){
            return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }
    }

        public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request,'status');
    }



    public function deleteSelected(Request $request){
        return $this->objService->deleteSelected($request);
    }

    // For Approved

    public function approvedContact(Request $request)
    {
        return $this->objService->approvedContact($request);
    }
    public function refusedContact(Request $request)
    {
        return $this->objService->refusedContact($request);
    }
}
