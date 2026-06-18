<?php

namespace App\Services\vendor;

use App\Models\CarReservation as ObjModel;
use App\Services\BaseService;
use App\Models\User;
use App\Models\Car;
use App\Models\City;
use App\Models\CarDriver;
use App\Models\CarReservation;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class CarReservationService extends BaseService
{
    protected string $folder = 'vendor/car_reservation';
    protected string $route = 'VendorCarsReservation';

    public function __construct(ObjModel $ObjModel, protected User $user )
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
                
                ->addColumn('driver_name', function ($obj) {
                    return $obj->driver?->driver_name;
                })
                ->addColumn('from_city_id', function ($obj) {
                    return $obj->fromcity?->name;
                })
                ->addColumn('to_city_id', function ($obj) {          
                    return $obj->tocity?->name;
                })
                ->addColumn('car_code', function ($obj) {
                    return $obj->car?->code;
                })
                ->addColumn('status', function ($row) {
                    $statuses = [
                        0 => ['label' => 'Pending'  ,   'class' => 'warning'],
                        1 => ['label' => 'Confirmed', 'class' => 'primary'],
                        2 => ['label' => 'Completed', 'class' => 'success'],
                        3 => ['label' => 'Cancelled', 'class' => 'danger'],
                    ];
                    $s = $statuses[$row->status] ?? ['label' => $row->status, 'class' => 'secondary'];
                    return '<span class="badge bg-'.$s['class'].'">'.$s['label'].'</span>';
                })
                ->rawColumns(['action', 'checkbox', 'status']) 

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

    public function create()
        {
            return view("{$this->folder}/parts/create", [
                'storeRoute' => route("{$this->route}.store"),
                'users'      => User::all(),
                'cars'       => Car::all(),
                'cities'     => City::all(),
                'drivers'    => CarDriver::select('id','driver_name')->where('status', 1)->get(),
                
                
            
            ]);
        }


        
    public function store($request)
    {
        
        try {
            CarReservation::create($request->only([
                'user_id', 'car_id', 'driver_id', 'from_city_id', 'to_city_id',
                'pickup_date', 'return_date', 'pickup_location', 'return_location',
                'passengers_count', 'price_per_day', 'discount', 'vat', 'total_price',
                'days_count', 'status'
            ]));
                    return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);

            } catch (\Exception $e) {
                    return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
    }


    public function edit($obj) 
    {
        $obj = $this->model->findOrFail($obj);

        return view("{$this->folder}/parts/edit", [
            'obj'        =>$obj,
            'reservation'=>$obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'users'      => User::all(),
            'cars'       => Car::all(),
            'cities'     => City::all(),
            'drivers'    => CarDriver::select('id','driver_name')->get(),

            ]);

    }


    public function update($request,$id)
    {   
        $obj = $this->model->findOrFail($id);
        try {
            $obj->update($request->only([
                'user_id', 'car_id', 'driver_id', 'from_city_id', 'to_city_id',
                'pickup_date', 'return_date', 'pickup_location', 'return_location',
                'passengers_count', 'price_per_day', 'discount', 'vat', 'total_price',
                'days_count', 'status'
            ]));
            
                return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);

            } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
    }
}
