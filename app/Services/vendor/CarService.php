<?php

namespace App\Services\vendor;

use App\Models\Car as ObjModel;
use App\Services\Admin\CompanyService;
use App\Services\Admin\CarModelservice;
use App\Services\BaseService;
use App\Models\Car;
use Yajra\DataTables\DataTables;

class CarService extends BaseService
{
    protected string $folder = 'vendor/car';
    protected string $route  = 'cars';

   
    public function __construct(
        ObjModel  $ObjModel,
        protected CompanyService $companyService,
        protected CarModelService $carModelService,
    ){
        parent::__construct($ObjModel);
    }

    public function index($request) 
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . $obj->name . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    ';
                    return $buttons;
                })->editColumn('car_model_id', function ($obj) {
                    return $obj->CarModel?->name;
                })->editColumn('company_id', function ($obj) {
                    return $obj->company?->name;
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('price_per_day', function ($object) {
                        return $object->price_per_day . 'EGY';
                })->editColumn('price_per_day_foreign', function ($object) {
                        return $object->price_per_day_foreign  . 'USD';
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


    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'companies' => $this->companyService->model->where('vendor_id', auth('vendor')->id())->get(),
            'carModels' => $this->carModelService->model->where('status', 1)->get(),
            'code' => $this->generateCode(),
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        try {

            $car = $this->createData($data);
            $car = $this->getById($car->id);
           

            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }


    public function edit($obj)
    {

        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'companies' => $this->companyService->model->where('vendor_id', auth('vendor')->id())->get(),
            'carModels' => $this->carModelService->model->where('status', 1)->get(),
            'updateRoute' => route("{$this->route}.update", $obj->id),
        ]);
    }


    public function update($data, $id)
    {
        try {
            $oldObj = $this->getById($id);
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), 'error' => $e->getMessage()]);
        }
    }

    public function getPrices($id)
    {
        $car = Car::findOrFail($id);
        return response()->json([
            'price_per_day' => $car->price_per_day,
            'price_per_day_foreign' => $car->price_per_day_foreign,

        ]);
    }

}   


    

    
