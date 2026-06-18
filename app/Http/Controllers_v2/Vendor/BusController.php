<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\BusRequest as ObjRequest;
use App\Http\Requests_v2\Admin\BusTimeRequest;
use App\Models\Bus as ObjModel;
use App\Services_v2\vendor\BusService as ObjService;
use Illuminate\Http\Request;

class BusController extends Controller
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

    public function busTimeStore(BusTimeRequest $data, $busId)
    {
        $data = $data->validated();
        return $this->objService->busTimeStore($data, $busId);
    }

    public function edit(ObjModel $bus)
    {

        return $this->objService->edit($bus);
    }

    public function update(ObjRequest $request, $id)
    {
        $data = $request->validated();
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



    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }

    public function busTimeShow($id)
    {

        return $this->objService->busTimeShow($id);
    }


    public function company_situation(Request $request)
    {
        return $this->objService->company_situation($request);
    }
}
