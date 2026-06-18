<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Api\addRoomReservationRequest;
use App\Http\Requests_v2\Api\cancelReservationRequest;
use App\Http\Requests_v2\Api\checkCouponRequest;
use App\Http\Requests_v2\Api\checkDuplicateRecommendedRoomsRequest;
use App\Http\Requests_v2\Api\checkPaymentRequest;
use App\Http\Requests_v2\Api\continueToPayRequest;
use App\Http\Requests_v2\Api\getMyReservationDetailsRequest;
use App\Http\Requests_v2\Api\LodgeDetailRequest;
use App\Http\Requests_v2\Api\LodgeRoomsRequest;
use App\Http\Requests_v2\Api\lodgeRequest;
use App\Services_v2\Api\ResidenceService as ObjService;

class ResidenceController extends Controller
{
    public function __construct(protected ObjService $objService)
    {

    }

    public function getPlaces()
    {
        return $this->objService->getPlaces();

    }

    public function getFacilities()
    {
        return $this->objService->getFacilities();

    }

    public function getLodgeDetail(LodgeDetailRequest $request)
    {
        return $this->objService->getLodgeDetail($request);

    }

    public function getLodgesRooms(LodgeRoomsRequest $request)
    {
        return $this->objService->getLodgesRooms($request);

    }

    public function getLodges(lodgeRequest $request)
    {
        return $this->objService->getLodges($request);

    }

    public function addRoomReservation(addRoomReservationRequest $request)
    {
        return $this->objService->addRoomReservation($request);

    }

    public function checkCoupon(checkCouponRequest $request)
    {
        return $this->objService->checkCoupon($request->all());

    }

    public function continueToPay(continueToPayRequest $request)
    {
        return $this->objService->continueToPay($request->all());

    }

    public function checkPayment(checkPaymentRequest $request)
    {
        return $this->objService->checkPayment( $request);

    }

    public function checkDuplicateRecommendedRooms( checkDuplicateRecommendedRoomsRequest $request)
    {

    return $this->objService->checkDuplicateRecommendedRooms($request->all());
    }









}
