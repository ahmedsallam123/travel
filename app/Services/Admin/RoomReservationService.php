<?php

namespace App\Services\Admin;

use App\Models\Place;
use App\Models\RoomReservation as ObjModel;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class RoomReservationService extends BaseService
{

    protected string $folder = 'admin/room_reservation';
    protected string $route = 'RoomReservation';


    public function __construct( protected Place $placeModel, ObjModel $objModel,protected  VendorService $vendorService)
    {
        parent::__construct($objModel);
    }

    
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();

            if ($request->filled('vendor_id')) {
                $obj = $obj->whereHas('roomReservationDetails.room.lodge.vendor', function ($query) use ($request) {
                    $query->where('id', $request->vendor_id);
                });
            }

                return DataTables::of($obj)
                ->editColumn('actions', function ($obj) {
                        return '
                                <button type="button" class="btn btn-primary open-modal-btn"
                                        data-id="'.$obj->id.'"
                                        data-roomNum="'.$obj->roomReservationDetails->count().'"
                                        data-totalnightsmodal="'.$obj->total_nights.'"
                                        data-totalPrice="'.$obj->total_price.'"
                                        data-guests="'.$obj->guest.'"
                                        >
                                    ' . trns('open_modal') . '
                                </button>
                            ';
                })
                ->addColumn('user_id', fn($obj) => $obj->user_id ? $obj->user->name : "-")
                ->editColumn('total_nights', fn($obj) => $obj->total_nights ?: "-")
                ->editColumn('total_price', fn($obj) => $obj->total_price ?: "-")
                ->editColumn('guest', fn($obj) => $obj->guest ?: "-")
                ->addColumn('vendor', fn($obj) => $obj->roomReservationDetails
                    ? $obj->roomReservationDetails->first()->room->first()->lodge->vendor->name
                    : "-")
                ->addColumn('lodge', fn($obj) => $obj->roomReservationDetails
                    ? $obj->roomReservationDetails->first()->room->first()->lodge->name
                    : "-")
                ->addColumn('room_num', fn($obj) => $obj->roomReservationDetails
                    ? $obj->roomReservationDetails->count()
                    : "-")
                ->addColumn('process', function ($obj) {
                    return match ($obj->process) {
                        0 => "pending",
                        1 => "process",
                        2 => "completed",
                        default => "-",
                    };
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                'vendors' => $this->vendorService->model->whereHas('lodges.rooms.reservations')->where('status', 1)->get(),
                "places" => $this->placeModel->pluck('name'),
                'route' => $this->route,
            ]);
        }
    }


}
