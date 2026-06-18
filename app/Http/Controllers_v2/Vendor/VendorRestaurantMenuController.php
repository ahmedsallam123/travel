<?php

namespace App\Http\Controllers_v2\Vendor;

use App\Http\Controllers_v2\Controller;
use App\Http\Requests_v2\Vendor\MenuRestaurantRequest;
use Illuminate\Http\Request;
use App\Models\RestaurantMenuCategory as ObjModel;
use App\Services_v2\vendor\VendorRestaurantMenuService as ObjService;

class VendorRestaurantMenuController extends Controller
{
    public function __construct( protected  ObjService $objService){

    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return $this->objService->create();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(MenuRestaurantRequest $request)
    {
        $data = $request->validated();
        return $this->objService->store($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return $this->objService->edit($id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(MenuRestaurantRequest $request, $id)
    {
        $data = $request->validated();
        return $this->objService->store($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function updateColumnSelected(Request $request)
    {
        return $this->objService->updateColumnSelected($request,'status');
    }

    public function destroy($id)
    {
        return $this->objService->delete($id);
    }





    public function deleteSelected(Request $request)
    {
        return $this->objService->deleteSelected($request);
    }

}
