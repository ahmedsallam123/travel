<?php

namespace App\Services\vendor;

use App\Models\RestaurantReservation as ObjModel;
use App\Services\Api\RestaurantService;
use App\Services\BaseService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class RestaurantVendorReservationService extends BaseService
{
    protected string $folder = 'vendor/restaurant_reservation';
    protected string $route = 'restaurantVendorReservation';

    public function __construct(ObjModel $objModel , protected RestaurantService $restaurantService)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)

                ->editColumn("restaurant_id" , function ($obj){
                    return $obj->restaurant->name;
                })
                ->editColumn("details", function ($obj) {
                    $detail = $obj->restaurantReservationDetauls->first();

                    return $detail && $detail->restaurantMenu ? '
                        <button type="button" class="btn btn-primary DetailsBtn" id="modalBtn"
                                data-id="' . $obj->id . '"
                                data-name="' . $obj->user_name . '"
                                data-details-title="' . $detail->restaurantMenu->getTranslation('title', app()->getLocale()) . '"
                                data-details-price="' . $detail->restaurantMenu->price . '"
                                data-details-discount="' . $detail->restaurantMenu->discount . '"
                                data-bs-toggle="modal"
                                data-bs-target="#DetailsModel">
                            ' . trns("show details") . '
                        </button>
                    ' : '-';
                })
                ->editColumn("process" , function ($obj){
                    if($obj->cancelled_at == null){
                        return match ((int)$obj->process) {
                            0 => "pending",
                            1 => "process",
                            2 => "completed",
                            default => "unknown"
                        };
                    }else{
                        return  Carbon::parse($obj->cancelled_at)->format("Y-m-d")  ;
                    }
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                'route' => $this->route,
            ]);
        }
    }
//

}
