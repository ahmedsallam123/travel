<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\addOrDeleteToFavRequest;
use App\Http\Requests\Api\AddRateRequest;
use App\Http\Requests\Api\addWhitelistPointsRequest;
use App\Http\Requests\Api\cancelReservationRequest;
use App\Http\Requests\Api\getMyReservationDetailsRequest;
use App\Http\Requests\Api\getMyReservationRequest;
use App\Services\Api\InGeneralService as ObjService;
use Illuminate\Http\Request;

class InGeneralController extends Controller
{
    public function __construct(
        protected ObjService $objService,


    )
    {

    }


    public function getMyReservation(getMyReservationRequest $request)
    {

        return $this->objService->getMyReservation($request->all());

    }

    public function getMyReservationDetails(getMyReservationDetailsRequest $request)
    {

        return $this->objService->getMyReservationDetails($request->all());
    }

    public function addOrDeleteToFav(addOrDeleteToFavRequest $request)
    {

        return $this->objService->addOrDeleteToFav($request->all());

    }

    public function getMyFavs(Request $request)
    {

        return $this->objService->getMyFavs($request->all());

    }

    public function cancelReservation(cancelReservationRequest $request)
    {

        return $this->objService->cancelReservation($request->all());

    }

    public function AddRate(AddRateRequest $request)
    {
        return $this->objService->AddRate($request->all());

    }

    public function getSettings()
    {

        return $this->objService->getSettings();

    }

    public function getNotifications()
    {
        return $this->objService->getNotifications();

    }

    public function seenNotification(Request $request)
    {
        return $this->objService->seenNotification($request->all());

    }

    public function changeLang(Request $request)
    {
        return $this->objService->changeLang($request->all());

    }

    public function continueToPayUsingPoints(Request $request)
    {
        return $this->objService->continueToPayUsingPoints($request->all());

    }

    public function getMyPointHistory()
    {
        return $this->objService->getMyPointHistory();
    }

    public function getPaymentMethods()
    {
        return $this->objService->getPaymentMethods();
    }

Public function addWhitelistPoints(addWhitelistPointsRequest $request)
    {
        return $this->objService->addWhitelistPoints($request->all());
    }


}
