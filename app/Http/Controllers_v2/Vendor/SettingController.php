<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\SettingRequest as ObjRequest;
use App\Services_v2\vendor\SettingService  as ObjService;
use Illuminate\Http\Request;

class SettingController extends Controller
{

    public function __construct(protected ObjService $objService){
    }


    public function index()
    {
        return $this->objService->index();
    } // index

    public function store(Request $request)
    {

        $data = $request->all();
        return $this->objService->store($data);
    }

    public function secure_settings()
    {
        return $this->objService->secure_settings();
    }

    public function secure_update(Request $request)
    {
        return $this->objService->secure_update($request);
    }

    public function secure_disable(Request $request)
    {
        return $this->objService->secure_disable($request);
    }
}
