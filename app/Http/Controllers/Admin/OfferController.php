<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OfferRequest as ObjRequest;
use App\Models\Offer as ObjModel;
use App\Services\Admin\OfferService as ObjService;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        // dd('here');
        return $this->objService->index($request);
    }




    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request, 'status');
    }



    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }
}
