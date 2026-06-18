<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\OfferRequest as ObjRequest;
use App\Models\Offer as ObjModel;
use App\Services_v2\Admin\OfferService as ObjService;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        // dd('here');
        return $this->objService->index($request);
    }


    public function updateColumnSelected(Request $request)
    {

        $action = $this->objService->updateColumnSelected($request, 'status');
        foreach ($request->ids as $id) {
            $obj = $this->objService->model->where('id', $id)->first();

            if ($obj && $obj->status == 1) {
                // send notifications to all active users
                $data = [
                    'title' => $obj->getTranslation('title', app()->getLocale()),

                    'body' => 'new offer added You can view it',
                    'reference_id' => $obj->id,
                    'reference_table' => 'offers',
                ];
                $this->sendFcm($data);
            }
        }
        return $action;
    }
}
