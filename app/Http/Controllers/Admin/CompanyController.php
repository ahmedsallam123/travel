<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyRequest as ObjRequest;
use App\Models\Company as ObjModel;
use App\Services\Admin\CompanyService as ObjService;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    
    public function __construct(protected ObjService $objService) {}


    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function create()
    {
        try {
            return $this->objService->create();
        } catch (\Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }

    public function store(ObjRequest $data)
    {
        try {

            $data = $data->validated();
            return $this->objService->store($data);
        } catch (\Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }


    public function edit(ObjModel $company)
    {
        return $this->objService->edit($company);
    }


    public function update(ObjRequest $request, $id)
    {
        try {
            $data = $request->validated();
            
            return $this->objService->update($data, $id);
        } catch (\Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }


    public function destroy($id)
    {
        try {
            return $this->objService->delete($id);
        } catch (\Exception $e) {
            return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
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
}
