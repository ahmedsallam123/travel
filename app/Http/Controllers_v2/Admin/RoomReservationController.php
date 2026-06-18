<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use Illuminate\Http\Request;
use App\Services_v2\Admin\RoomReservationService as objService;

class RoomReservationController extends Controller
{
    public function __construct(  protected  objService $ObjService){}

    public function index(Request $request)
    {
        return $this->ObjService->index($request);
    }



}
