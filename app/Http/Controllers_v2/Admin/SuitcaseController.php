<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Services_v2\Admin\SuitcaseService as ObjService;
use Illuminate\Http\Request;

class SuitcaseController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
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
                    'body' => 'new suitcase added You can view it',
                    'reference_id' => $obj->id,
                    'reference_table' => 'suitcases',
                ];
                $this->sendFcm($data);
            }
        }
        return $action;
    }

    public function suitcaseAccept(Request $request)
    {
        return $this->objService->suitcaseAccept($request);
    }
    public function suitcaseReject(Request $request)
    {
        return $this->objService->suitcaseReject($request);
    }
    public function suitcaseTravelSchedule(Request $request)
    {
        return $this->objService->suitcaseTravelSchedule($request);
    }
}
