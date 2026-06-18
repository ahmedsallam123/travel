<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\WithdrawPointRequest as ObjRequest;
use App\Models\WithdrawPoint as ObjModel;
use App\Services\Admin\WithdrawPointService as ObjService;
use Illuminate\Http\Request;

class WithdrawPointController extends Controller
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

    public function approvedWithdraw(Request $request)
    {
        return $this->objService->approvedWithdraw($request);
    }
    public function refusedWithdraw(Request $request)
    {
        return $this->objService->refusedWithdraw($request);
    }


}
