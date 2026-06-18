<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\CityRequest as ObjRequest;
use App\Models\City as ObjModel;
use App\Services_v2\vendor\HomeService as ObjService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index()
    {
        return $this->objService->index();
    }

}
