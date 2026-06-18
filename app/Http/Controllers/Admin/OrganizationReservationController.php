<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\OrganizationReservationService as ObjService;

class OrganizationReservationController extends Controller
{

    public function __construct( protected ObjService $objService){}
    
    
    public function index(Request $request)
    {
     return   $this->objService->index($request);
    }

}
