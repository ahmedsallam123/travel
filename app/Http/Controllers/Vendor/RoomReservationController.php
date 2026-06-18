<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
//use App\Http\Requests\Admin\RoomReservationRequest as ObjRequest;
use App\Models\RoomReservation as ObjModel;
use App\Services\vendor\RoomReservationService as ObjService;
use Illuminate\Http\Request;

class RoomReservationController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

}
