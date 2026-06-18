<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;

use App\Http\Requests_v2\Api\contactUsRequest;
use Illuminate\Http\Request;
use App\Services_v2\Api\OtherService as Service;

class OtherController extends Controller
{
    public function __construct(protected Service $service)
    {

    }

    public function getServices()
    {
        return $this->service->getServices();

    }

    public function getSubServices(Request $request)
    {
        return $this->service->getSubServices($request);

    }



    public function getSubServicesDetails($id)
    {
        
        return $this->service->getSubServicesDetails($id);

    }

    public function contactUs(contactUsRequest $request)
    {
        return $this->service->contactUs($request->all());

    }





}
