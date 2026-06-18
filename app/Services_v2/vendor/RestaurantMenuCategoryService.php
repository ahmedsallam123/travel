<?php

namespace App\Services_v2\vendor;

use App\Models\RestaurantMenuCategory as ObjModel;
use App\Services_v2\Admin\RestaurantService;
use App\Services_v2\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class RestaurantMenuCategoryService extends BaseService
{

    // test for upload 
    protected string $folder = 'vendor/restaurant_menu_category';
    protected string $route = 'restaurant_menu_categories';

    public function __construct(ObjModel $objModel, protected RestaurantService $restaurantService)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '';

                    $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    return $buttons;
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('restaurant_id', function ($obj) {
                    return $obj->restaurant->name;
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
        $restaurant = $this->restaurantService->model->where('status', 1)->where('vendor_id', Auth::guard('vendor')->user()->id)->get();
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'restaurants' => $restaurant
        ]);
    }

    public function store($data)
    {
        try {
            $this->createData($data);
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function edit($obj)
    {
        $restaurant = $this->restaurantService->model->where('status', 1)->where('vendor_id', Auth::guard('vendor')->user()->id)->get();

        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'restaurants' => $restaurant

        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);


        try {
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
}
