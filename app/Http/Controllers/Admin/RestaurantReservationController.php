<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestaurantReservationRequest as ObjRequest;
use App\Models\RestaurantReservation as ObjModel;
use App\Services\Admin\RestaurantReservationService as ObjService;
use Illuminate\Http\Request;

class RestaurantReservationController extends Controller
{

    public function __construct(protected ObjService $objService) {}

    
    public function index(Request $request)
    {
        return $this->objService->index($request);
    }


}
