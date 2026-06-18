<?php

namespace App\Http\Controllers\Vendor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\vendor\OfferPackageService as ObjService;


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
