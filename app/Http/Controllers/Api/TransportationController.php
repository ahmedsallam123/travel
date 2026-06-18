<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AddBusReservationRequest;
use App\Http\Requests\Api\checkPaymentTransportationRequest;
use App\Http\Requests\Api\checkTransportationCouponRequest;
use App\Http\Requests\Api\continueToPayTransportationRequest;
use App\Http\Requests\Api\getAvailableBusRequest;
use App\Http\Requests\Api\getAvailableChairsRequest;
use Illuminate\Http\Request;
use App\Services\Api\transportationService as Service;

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
