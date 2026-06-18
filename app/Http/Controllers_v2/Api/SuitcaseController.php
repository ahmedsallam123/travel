<?php

namespace App\Http\Controllers_v2\Api;

use Illuminate\Http\Request;

use App\Http\Controllers_v2\Controller;
use App\Services_v2\Api\SuitcaseService as ObjService;
use App\Http\Requests_v2\Api\addSuitcaseReservationRequest;

class SuitcaseController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function addSuitcaseReservation(addSuitcaseReservationRequest $request)
    {
        return $this->objService->addSuitcaseReservation($request->validated());
    }

        public function checkCoupon(Request $request)
    {
        return $this->objService->checkCoupon($request);

    }

        public function continueToPaySuitcase(Request $request)
    {
        return $this->objService->continueToPaySuitcase($request);
    }

        public function checkPaymentSuitcase(Request $request)
    {
        return $this->objService->checkPaymentSuitcase( $request);

    }
}
