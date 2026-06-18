<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Services\Api\SuitcaseService as ObjService;
use App\Http\Requests\Api\addSuitcaseReservationRequest;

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
