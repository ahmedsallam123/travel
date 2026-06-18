<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\RestaurantReservationRequest as ObjRequest;
use App\Models\RestaurantReservation as ObjModel;
use App\Services_v2\Admin\RestaurantReservationService as ObjService;
use Illuminate\Http\Request;

class RestaurantReservationController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }


}
