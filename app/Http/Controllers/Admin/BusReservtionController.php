<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Admin\BusReservtionService as service;


class BusReservtionController extends Controller
{

    public function __construct(protected service $ObjService){}

    
    public function index(Request $request)
    {
        return $this->ObjService->index($request);
    }
}
