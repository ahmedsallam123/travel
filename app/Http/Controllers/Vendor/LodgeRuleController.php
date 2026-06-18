<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LodgeRuleRequest as ObjRequest;
use App\Services\vendor\LodgeRuleService as ObjService;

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
