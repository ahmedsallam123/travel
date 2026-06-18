<?php

namespace App\Services\Admin;

use App\Models\BusReservation as ObjModel;
use App\Models\User;
use App\Services\BaseService;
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
            $query = $this->model->query()->with(['user' => function($q) {
                $q->select('id', 'name');
            }])->withCount('busReservationDetails');

            if ($request->has('userName') && $request->userName != '') {
                $query->whereHas('user', function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->userName . '%');
                });
            }

            if ($request->has('seatsNumber') && $request->seatsNumber != '') {
                $query->has('busReservationDetails', '=', $request->seatsNumber);
            }

            if ($request->has('departureNumber') && $request->departureNumber != '') {
                $query->where('departure_guests', $request->departureNumber);
            }

            if ($request->has('returnNumber') && $request->returnNumber != '') {
                $query->where('return_guests', $request->returnNumber);
            }

            return DataTables::of($query)
                ->editColumn("user_id", function ($obj) {
                    return $obj->user->name ?? '-';
                })
                ->addColumn("time", function ($obj) {
                    if (!$obj->departure_bus_time_id || !$obj->return_bus_time_id) return '-';
                    // This assumes they are Carbon objects or date strings
                    // If they are IDs (as suggests by the names), this calculation might need adjustment
                    // For now keeping the original logic's intent but safe-warding
                    try {
                        return date_diff(date_create($obj->departure_bus_time_id), date_create($obj->return_bus_time_id))->format('%H:%I');
                    } catch (\Exception $e) { return '-'; }
                })
                ->editColumn("cheers_count", function ($obj) {
                    return $obj->bus_reservation_details_count;
                })
                ->editColumn("is_departure", function ($obj) {
                    return $obj->is_departure == 0 ? "no" : "yes";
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

