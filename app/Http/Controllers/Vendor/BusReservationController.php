<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BusReservationRequest as ObjRequest;
use App\Models\BusReservation as ObjModel;
use App\Services\vendor\BusReservationService as ObjService;
use Illuminate\Http\Request;

class BusReservationController extends Controller
{


    public function __construct(protected ObjService $objService) {}

    
    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

}
