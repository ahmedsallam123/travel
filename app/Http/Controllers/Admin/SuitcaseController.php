<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\SuitcaseService as ObjService;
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
