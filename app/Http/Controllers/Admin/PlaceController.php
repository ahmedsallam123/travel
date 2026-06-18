<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PlaceRequest as ObjRequest;
use App\Models\Place as ObjModel;
use App\Services\Admin\PlaceService as ObjService;
use Illuminate\Http\Request;

class PlaceController extends Controller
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
        try{
            $data = $data->validated();
                return $this->objService->store($data);

        }catch(\Exception $e){
                return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        }
    }

    public function edit(ObjModel $place)
    {
        return $this->objService->edit($place);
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
}
