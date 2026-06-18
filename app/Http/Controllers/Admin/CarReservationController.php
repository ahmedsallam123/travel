<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\CarReservationService as ObjService;


class CarReservationController extends Controller
{

    public function __construct(protected ObjService $ObjService) {}

    public function index(Request $request)
    {
        return $this->ObjService->index($request);
    }

    public function create()
    {
        return $this->ObjService->create();
    }
    
}
