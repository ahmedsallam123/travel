<?php

namespace App\Services_v2\vendor;

use App\Models\BusReservation as ObjModel;
use App\Services_v2\BaseService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class BusReservationService extends BaseService
{
    protected string $folder = 'vendor/bus_reservation';
    protected string $route = 'VendorBussReservation';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn("user_id" ,function ($obj){
                    return $obj->user->name;
                })
                ->editColumn("process" ,function ($obj){
                    return $obj->cancelled_at
                        ?   Carbon::parse($obj->cancelled_at)->format("Y-m-d")
                        :
                             match($obj->process){
                                0 => "pending",
                                1 => "process",
                                2 => "completed",
                    };

                })

                ->addColumn("details", function ($obj) {
                    $detail = $obj->busReservationDetails->first();

                    return $detail && $detail->busChair ? '
                        <button type="button" class="btn btn-primary DetailsBtn" id="modalBtn"
                                data-id="' . $obj->id . '"
                                data-details-char_number="' . $detail->busChair->number . '"
                                data-details-bus_model_id="' . $detail->busChair->bus->bus_model_id . '"
                                data-name = "'.$detail->busChair->bus->company->id.'"

                                data-bs-toggle="modal"
                                data-bs-target="#DetailsModel">
                            ' . trns("show details") . '
                        </button>
                    ' : '-';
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

}
