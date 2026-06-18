<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;

use App\Models\Organization as ObjModel;
use App\Models\OrganizationHour;
Use App\Services\vendor\OrganizationHoursService as ObjService;
use Illuminate\Http\Request;

class VendorOrganizationHourController extends Controller
{
    public function __construct(protected ObjService $objService , protected ObjModel $objModel) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function create()
    {
        return $this->objService->create();
    }



    public function store(ObjRequest $data)
    {
        $data = $data->validated();
        return $this->objService->store($data);
    }



    public function edit($id)
    {
        $model = $this->objModel->find($id);
        return $this->objService->edit($model);
    }

    public function update(Request $request, $id)
    {
        $data = $request->except('_method' , "_token");
        return $this->objService->update($data, $id);
    }

    public function destroy($id)
    {
        return $this->objService->delete($id);
    }

    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request, 'status');
    }

    public function OrganizationTimeShow($organization_id)
    {
        return $this->objService->OrganizationTimeShow($organization_id);
    }

    public function OrganizationTimeUpdate(Request $request, $id)
    {
        return $this->objService->OrganizationTimeUpdate($request, $id);
    }


    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }


}
