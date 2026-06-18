<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Api\AddBusReservationRequest;
use App\Http\Requests_v2\Api\checkPaymentTransportationRequest;
use App\Http\Requests_v2\Api\checkTransportationCouponRequest;
use App\Http\Requests_v2\Api\continueToPayTransportationRequest;
use App\Http\Requests_v2\Api\getAvailableBusRequest;
use App\Http\Requests_v2\Api\getAvailableChairsRequest;
use Illuminate\Http\Request;
use App\Services_v2\Api\transportationService as Service;

class TransportationController extends Controller
{
    public function __construct(protected Service $service)
    {

    }

    public function getCompanies(Request $request)
    {
        return $this->service->getCompanies($request);

    }

    public function getCompanyStation(Request $request)
    {
        return $this->service->getCompanyStation($request);

    }

    public function getAvailableBuses(getAvailableBusRequest $request)
    {
        return $this->service->getAvailableBuses($request);

    }


      public function getAvailableChairs(getAvailableChairsRequest $request)
    {
        return $this->service->getAvailableChairs($request);

    }


    public function addBusReservation(AddBusReservationRequest $request)
    {
        return $this->service->addBusReservation($request);

    }

    public function checkTransportationCoupon(checkTransportationCouponRequest $request)
    {

        return $this->service->checkTransportationCoupon($request);

    }

    public function continueToPayTransportation(continueToPayTransportationRequest $request)
    {

        return $this->service->continueToPayTransportation($request);

    }


    public function checkPaymentTransportation(checkPaymentTransportationRequest $request)
    {

        return $this->service->checkPaymentTransportation($request);

    }



}
