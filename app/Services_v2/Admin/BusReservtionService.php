<?php

namespace App\Services_v2\Admin;

use App\Models\BusReservation as ObjModel;
use App\Models\User;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class BusReservtionService extends BaseService
{
    protected string $folder = 'admin/bus_reservation';
    protected string $route = 'BussReservation';

    public function __construct(ObjModel $objModel , protected User $userModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
            ->editColumn("user_id" , function ($obj){
                return $obj->user->name  ;
            })
            ->addColumn("time" , function ($obj){
                return date_diff($obj->departure_bus_time_id	 , $obj->return_bus_time_id	)->format('%H:%I');
            })
            ->editColumn("return_date" , function ($obj){
                return $obj->return_date  ;
            })
            ->editColumn("departure_date" , function ($obj){
                return $obj->departure_date  ;
            })
            ->editColumn("return_guests" , function ($obj){
                return $obj->return_guests  ;
            })
            ->editColumn("total_price_after_vat" , function ($obj){
                return $obj->total_price_after_vat  ;
            })
            ->editColumn("total_price" , function ($obj){
                return $obj->total_price  ;
            })
            ->editColumn("cheers_count" , function ($obj){
                return $obj->busReservationDetails->count();
            })->editColumn("is_departure" , function ($obj){
                return $obj->is_departure == 0 ? "no" : "yes";
            })

                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                "users" => $this->userModel->whereHas('busReservation')->pluck('name'),
                'route' => $this->route,
            ]);
        }
    }






}

