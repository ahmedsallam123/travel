<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\RoomReservationService as objService;

class RoomReservationController extends Controller
{

    public function __construct(  protected  objService $ObjService){}

    
    public function index(Request $request)
    {
        return $this->ObjService->index($request);
    }



}
