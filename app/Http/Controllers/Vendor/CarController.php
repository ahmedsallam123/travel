<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CarRequest as ObjRequest;
use App\Models\Car as ObjModel;
use App\Services\vendor\CarService as ObjService;



class CarController extends Controller
{

    public function __construct(protected ObjService $ObjService){}   

    public function index(Request $request)
    {
        return $this->ObjService->index($request);
    }

    public function create()
    {
        return $this->ObjService->create();
    }

    public function store(ObjRequest $data)
    {
        $data = $data->validated();
        return $this->ObjService->store($data);
    }

    public function edit(ObjModel $car)
    {
        return $this->ObjService->edit($car);
    }

    public function update(ObjRequest $request, $id)
    {
        $data = $request->validated();
        return $this->ObjService->update($data, $id);
    }

    public function destroy($id)
    {
        return $this->ObjService->delete($id);
    }

    public function updateColumnSelected(Request $request)
    {
        return $this->ObjService->updateColumnSelected($request, 'status');
    }

    public function deleteSelected(Request $request)
    {
        return $this->ObjService->deleteSelected($request);
    }

    public function getPrices($id)
    {
        return $this->ObjService->getPrices($id);
    }

    
}
