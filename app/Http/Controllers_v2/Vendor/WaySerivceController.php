<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Models\WayService as ObjModel;
use App\Services_v2\vendor\WayServiceService as ObjService;
use Illuminate\Http\Request;

class WaySerivceController extends Controller
{
    public function __construct(protected ObjService $objService)
    {
    }

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

}
