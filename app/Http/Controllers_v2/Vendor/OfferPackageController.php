<?php

namespace App\Http\Controllers_v2\Vendor;

use Illuminate\Http\Request;
use App\Http\Controllers_v2\Controller;
use App\Services_v2\vendor\OfferPackageService as ObjService;


class OfferPackageController extends Controller
{
    public function __construct(protected ObjService $objService)
    {
    }

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function subscribe(Request $request)
    {
        return $this->objService->subscribe($request);
    }


    public function paymentCallback(Request $request)
    {
        return $this->objService->paymentCallback($request);
    }


}
