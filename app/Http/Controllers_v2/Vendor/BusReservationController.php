<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\BusReservationRequest as ObjRequest;
use App\Models\BusReservation as ObjModel;
use App\Services_v2\vendor\BusReservationService as ObjService;
use Illuminate\Http\Request;

class BusReservationController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

}
