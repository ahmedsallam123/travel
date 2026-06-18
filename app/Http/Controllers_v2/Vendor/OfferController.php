<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Admin\OfferRequest as ObjRequest;
use App\Models\Offer as ObjModel;
use App\Services_v2\vendor\OfferService as ObjService;

use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function __construct(protected ObjService $objService) {}

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function create()
    {
        return $this->objService->create();
    }

    public function store(ObjRequest $data)
    {

        $data = $data->validated();
        return $this->objService->store($data);
    }

    public function edit(ObjModel $offersVendor)
    {
        return $this->objService->edit($offersVendor);
    }

    public function update(ObjRequest $request, $id)
    {
        $data = $request->validated();
        return $this->objService->update($data, $id);
    }


    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request, 'status');
    }



    public function getCategoryModule(Request $request)
    {
        return $this->objService->getCategoryModule($request);
    }
}
