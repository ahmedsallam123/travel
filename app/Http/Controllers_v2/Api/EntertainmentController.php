<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;

use App\Http\Requests_v2\Api\addEntertainmentReservationRequest;
use Illuminate\Http\Request;
use App\Http\Requests_v2\Api\WayServiceApiRequest;
use App\Services_v2\Api\EntertainmentService as Service;

class EntertainmentController extends Controller
{
    public function __construct(protected Service $service)
    {

    }

    public function getWays()
     {

         return $this->service->getWays();

     }

    public function getOrganizations(Request $request)
     {

         return $this->service->getOrganizations($request);

     }
     public function getOrganizationDetails($id)
     {

         return $this->service->getOrganizationDetails($id);

     }

    public function addEntertainmentReservation(addEntertainmentReservationRequest $request)
    {

        return $this->service->addEntertainmentReservation($request);
     }
    public function checkCoupon(Request $request)
    {
        return $this->service->checkCoupon($request);

    }

    public function continueToPayEntertainment(Request $request)
    {
        return $this->service->continueToPayEntertainment($request);
    }

    public function checkPaymentEntertainment(Request $request)
    {
        return $this->service->checkPaymentEntertainment( $request);

    }



    public function getWayServiceCategory()
    {
        return $this->service->getWayServiceCategory();
    }

    public function getWayService(WayServiceApiRequest $request)
    {
        return $this->service->getWayService($request);
    }




}
