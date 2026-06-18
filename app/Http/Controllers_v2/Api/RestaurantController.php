<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;

use App\Http\Requests_v2\Api\addRestaurantReservationRequest;
use App\Http\Requests_v2\Api\checkPaymentRequest;
use App\Services_v2\Api\RestaurantService as ObjService;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function __construct(protected ObjService $objService)
    {

    }

    public function getCategoryRestaurants()
    {
        return $this->objService->getCategoryRestaurants();

    }

    public function getRestaurants(Request $request)
    {
        return $this->objService->getRestaurants($request);

    }

    public function getRestaurantDetails($id)
    {
        return $this->objService->getRestaurantDetails($id);

    }

    public function getMenuCategoryRestaurants(Request $request)
    {
        return $this->objService->getMenuCategoryRestaurants($request);

    }


    public function getRestaurantMenu(Request $request)
    {
        return $this->objService->getRestaurantMenu($request);

    }

    public function addRestaurantReservation(addRestaurantReservationRequest $request)
    {
        return $this->objService->addRestaurantReservation($request);

    }

    public function checkCoupon(Request $request)
    {
        return $this->objService->checkCoupon($request);

    }

    public function continueToPayRestaurant(Request $request)
    {
        return $this->objService->continueToPayRestaurant($request);
    }

    public function checkPaymentRestaurant(Request $request)
    {
        return $this->objService->checkPaymentRestaurant( $request);

    }




}
