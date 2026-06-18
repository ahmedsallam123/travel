<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\RoomRequest as ObjRequest;
use App\Models\Room as ObjModel;
use App\Services_v2\vendor\RoomService as ObjService;
use Illuminate\Http\Request;

class RoomController extends Controller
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

    public function edit(ObjModel $room)
    {
        return $this->objService->edit($room);
    }

    public function update(ObjRequest $request, $id)
    {
        $data = $request->validated();
        return $this->objService->update($data, $id, $request);
    }

    public function destroy($id)
    {
        return $this->objService->delete($id);
    }

        public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request,'status');
    }

    public function deleteSelected(Request $request){
        return $this->objService->deleteSelected($request);
    }

    public function recommend(Request $request)
    {
        return $this->objService->recommend($request);
    }
}
