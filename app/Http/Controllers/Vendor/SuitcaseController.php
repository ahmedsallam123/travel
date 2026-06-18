<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\suitcaseRequest as ObjRequest;
use App\Models\Suitcase as ObjModel;
use App\Services\vendor\SuitCaseService as ObjService;

use Illuminate\Http\Request;

class SuitcaseController extends Controller
{
    public function __construct(protected ObjService $objService) {}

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

    public function edit(ObjModel $suitcaseVendor)
    {
        return $this->objService->edit($suitcaseVendor);
    }

    public function update(ObjRequest $request, $id)
    {
        $data = $request->validated();
        return $this->objService->update($data, $id);
    }

    public function destroy($id)
    {
        return $this->objService->destroy($id);
    }

    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request, 'status');
    }



    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }

    public function suitcaseTravelSchedule(Request $request)
    {
        return $this->objService->suitcaseTravelSchedule($request);
    }
}
