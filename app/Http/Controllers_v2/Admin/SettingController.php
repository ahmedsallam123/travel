<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\SettingRequest as ObjRequest;
use App\Http\Requests_v2\Admin\SettingRequest;
use App\Services_v2\Admin\SettingService  as ObjService;
use Illuminate\Http\Request;

class SettingController extends Controller
{

    public function __construct(protected ObjService $objService){
    }


    public function index()
    {
        return $this->objService->index();
    }

    public function store(SettingRequest $request)
    {
        // try{
            $data = $request->all();
            return $this->objService->store($data);
        // }catch(\Exception $e){
        //     return  response()->json(['status' => 405, 'message' => trns("field" .$e->getMessage())]);
        // }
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
