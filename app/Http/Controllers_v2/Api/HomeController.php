<?php

namespace App\Http\Controllers_v2\Api;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Api\HomeFilterRequest;
use App\Services_v2\Api\HomeScreenService as ObjService;

class HomeController extends Controller
{
    public function __construct(protected ObjService $objService)
    {

    }

    public function home()
    {
        return $this->objService->home();
    }

    public function homeFilter(HomeFilterRequest $request)
    {

        return $this->objService->homeFilter($request);
    }

    public function getCities()
    {

        return $this->objService->getCities();

    }

    public function getCountries()
    {

        return $this->objService->getCountries();

    }
    public function getSuitcases()
    {
        return $this->objService->getSuitcases();
    }

    public function getSuitcasesDetails($id)
    {
        return $this->objService->getSuitcasesDetails($id);
    }
}
