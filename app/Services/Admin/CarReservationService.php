<?php

namespace App\Services\Admin;

use App\Models\CarReservation as ObjModel;
use App\Models\User;
use App\Models\CarModel;
use App\Models\City;
use App\Models\CarDriver;
use App\Models\CarTime;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;
use Override;
use Yajra\DataTables\DataTables;

class CarReservationService extends BaseService
{
    protected string $folder = 'admin/car_reservations';
    protected string $route = 'car_reservations';

    public function __construct(ObjModel $ObjModel, protected User $user)
    {
        return parent::__construct($ObjModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {

            $query = $this->model->with([
                'user:id,name',
                'driver:id,driver_name',
                'car:id,code'
            ]);

            $query->when($request->userName, function ($q) use ($request) {
                $q->whereHas('user', function ($user) use ($request) {
                    $user->where('name', 'like', '%' . $request->userName . '%');
                });
            });

            $query->when($request->driver, function ($q) use ($request) {
                $q->whereHas('driver', function ($driver) use ($request) {
                    $driver->where('driver_name', 'like', '%' . $request->driver . '%');
                });
            });

            $query->when($request->car, function ($q) use ($request) {
                $q->whereHas('car', function ($car) use ($request) {
                    $car->where('code', 'like', '%' . $request->car . '%');
                
                });
            });

            return DataTables::of($query)

                ->addColumn('action', function ($obj) {
                    return '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . $obj->name . '">
                            <i class="fas fa-trash"></i>
                        </button>
                        
                    ';
                })

                ->editColumn('user_id', function ($obj) {
                    return $obj->user?->name;
                })
                ->editColumn('pickup_location', function ($obj) {
                    if (!$obj->pickup_location) return '-';
                    $url = "https://www.google.com/maps/?q={$obj->pickup_location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-sm btn-primary'> " . trns('show_on_map') . "</a>";
                })
                ->editColumn('return_location', function ($obj) {
                    if (!$obj->return_location) return '-';
                    $url = "https://www.google.com/maps/?q={$obj->return_location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-sm btn-primary'> " . trns('show_on_map') . "</a>";
                })
                ->addColumn('from_city_id', function ($obj) {
                    return $obj->fromcity?->name;
                })
                ->addColumn('to_city_id', function ($obj) {          
                    return $obj->tocity?->name;
                })
                
                ->addColumn('driver_name', function ($obj) {
                    return $obj->driver?->driver_name;
                })
                ->addColumn('car_code', function ($obj) {
                    return $obj->car?->code;
                })

                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        }

        return view($this->folder . '/index', [
            'createRoute' => route($this->route . '.create'),
            'bladeName'   => trns($this->route),
            'route'       => $this->route,
        ]);
    }

    
}