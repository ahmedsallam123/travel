<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use Illuminate\Http\Request;
use App\Models\OrganizationReservation as ObjModel;
use App\Services_v2\vendor\OrganizationReservationService as ObjService;

class OrganizationReservationController extends Controller
{
    public function __construct(protected ObjModel $objModel , protected ObjService $objService){}
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return $this->objService->index($request);
    }


}
