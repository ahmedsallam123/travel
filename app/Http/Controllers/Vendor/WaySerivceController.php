<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\WayService as ObjModel;
use App\Services\vendor\WayServiceService as ObjService;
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
