<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\LodgeRuleRequest as ObjRequest;
use App\Services_v2\vendor\LodgeRuleService as ObjService;

use Illuminate\Http\Request;

class LodgeRuleController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index( )
    {
        return $this->objService->index();
    }



    public function update(ObjRequest $request, $id)
    {

        $data = $request->validated();
        return $this->objService->update($data, $id);
    }


    public function getLodge($id)
    {
        return $this->objService->getLodge($id);

    }




}
