<?php

namespace App\Services\vendor;

use App\Models\CarDriver as ObjModel;
use App\Services\BaseService;
use App\Models\Car;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Route;



class CarDriverService extends BaseService
{
    
    protected string $folder = 'vendor/car_driver';
    protected string $route = 'cars_driver';

    

    public function __construct(
        ObjModel $objModel,
        protected CarService $carService,
    )
    {
        parent::__construct($objModel);
    }

    public function index($request) 
    {
        if ($request->ajax()) {
            $object = $this->getDataTable();
            return DataTables::of($object)
                ->addColumn('action', function ($object) {
                    $buttons = '
                        <button type="button" data-id="' . $object->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $object->id . '" data-title="' . $object->name . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    ';
                    return $buttons;
                
                    
                })->editColumn('status', function ($object) {
                    return $this->statusDatatable($object);
                })->editColumn('name', function ($object) {
                    return $object->getTranslation('name', app()->getLocale());
                })->editColumn('driver_phone', function ($object) {
                    return $object->driver_phone;
                })
                ->editColumn('national_id', function ($object) {
                    return $object->national_id;
                })
                
                
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
            } else {
                return view($this->folder . '.index', [
                    'createRoute' => route($this->route . '.create'),
                    'bladeName' => trns($this->route),
                    'route' => $this->route,

                ]);

            }   
                
        }

        public function create()
        {
           
            return view("{$this->folder}/parts/create", [
                'storeRoute' => route("{$this->route}.store"),
                'cars' => Car::all(), 
                
            
            ]);
        }


        public function store($request)
        {
            
            $data = $request->only(['driver_name', 'status', 'car_id', 'driver_phone','national_id']);

            try {
            $this->createData($data);
                return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);

            } catch (\Exception $e) {
                    return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
        }


        public function edit($object)
        {
            $object = $this->model->findOrFail($object);

            return view("{$this->folder}/parts/edit", [
                'object'      => $object,
                'cars' => $this->carService->model->get(),
                'updateRoute' => route("{$this->route}.update", $object->id),
            ]);
        }


        public function update($request, $id)
        {
            $object = $this->model->findOrFail($id);

            $data = $request->only(['driver_name', 'status', 'car_id', 'driver_phone', 'national_id']);

            try {
                $this->updateData($id, $data);
                return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);

            } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
        }

}