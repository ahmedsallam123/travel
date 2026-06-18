<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Http\Requests\Api\contactUsRequest;
use Illuminate\Http\Request;
use App\Services\Api\OtherService as Service;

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
