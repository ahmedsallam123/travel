<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest as ObjRequest;
use App\Models\Coupon as ObjModel;
use App\Services\Admin\CouponService as ObjService;
use Illuminate\Http\Request;

class CouponController extends Controller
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
        try {
            $data = $data->validated();
                return $this->objService->store($data);

        } catch (\Exception $e) {
                return  response()->json(['status' => 405, 'message' => trns("field" . $e->getMessage())]);
        }
    }

    public function edit(ObjModel $coupon)
    {
        return $this->objService->edit($coupon);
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
            $usedCoupon=$this->objService->getById($id);
            if($usedCoupon->used>0){
                return  response()->json(['status' => 405, 'message' => trns("this_coupon_not_be_deleted_because_it_is_used")]);
            }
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
