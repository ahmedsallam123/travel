<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeFilterRequest;
use App\Services\Api\HomeScreenService as ObjService;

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
