<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use Illuminate\Http\Request;
use App\Services\vendor\CarDriverService as ObjService;


class CarDriverController extends Controller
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

    public function store(Request $request)
    {
        
        return $this->objService->store($request);
    }

    public function edit($id)
    {
        return $this->objService->edit($id);
    }

    public function update(Request $request, $id)
    {
        return $this->objService->update($request, $id);
    }

    public function destroy($id)
    {
        return $this->objService->delete($id);
    }

    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request,'status');
    }

    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }
    
}
