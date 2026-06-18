<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
//use App\Http\Requests_v2\Admin\RoomReservationRequest as ObjRequest;
use App\Models\RoomReservation as ObjModel;
use App\Services_v2\vendor\RoomReservationService as ObjService;
use Illuminate\Http\Request;

class RoomReservationController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

}
