<?php

namespace App\Services\vendor;

use App\Models\Restaurant;
use App\Models\RestaurantMenu;
use App\Models\RestaurantMenu as ObjModel;
use App\Models\RestaurantMenuCategory;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;


class VendorRestaurantMenuService extends BaseService
{

    protected string $folder = 'vendor/restaurant_menu';
    protected string $route = 'restaurant_menu';
    protected string $bladeName = 'index';

    public function __construct(\App\Models\RestaurantMenu $objModel )
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {

        if ($request->ajax()) {
            
            $restaurant = auth("vendor")->user()->restaurants->first();
            if ($restaurant && $restaurant->status == 1 && $restaurant->has_menu == 1) {
                $obj = \App\Models\RestaurantMenu::where("restaurant_id", $restaurant->id)->get();
            }else{
                $obj = collect();
            }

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
                })
                ->editColumn('title', function ($obj) {
                    return $obj->getTranslation('title', app()->getLocale());
                })
                ->editcolumn('image', function ($obj) {

                    return $this->imageDataTable($obj->image);
                })
                ->editColumn('restaurant_id', function ($obj) {
                    return $obj->restaurant ? $obj->restaurant->name : "--";
                })
                ->editColumn('restaurant_menu_category_id', function ($obj) {
                    return $obj->restaurant_menu_category_id ? $obj->restaurantMenuCategory->name : "--";
                })
                ->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })
                ->editColumn('description', function ($obj) {
                    return $obj->description ? $obj->description : "--";
                })
                ->editColumn('price', function ($obj) {
                    return $obj->price ? $obj->price : "--";
                })
                ->editColumn('discount', function ($obj) {
                    return $obj->discount ? $obj->discount : "--";
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->bladeName),
                'route' => $this->route,
            ]);
        }
    }

    public function create()
    {
        return view("{$this->folder}/parts/create", [
            "restaurants" => Restaurant::where("vendor_id", auth()->guard("vendor")->id())->where("has_menu" , 1)->get(),
            "restaurantMenuCategory" => RestaurantMenuCategory::get(),
            'storeRoute' => route("{$this->route}.store")
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {
        try {
            if (isset($data['image'])) {
                $data['image'] = $this->handleFile($data['image'], 'Restaurant');
            }

            $this->createData($data);
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function edit($id)
    {
        return view("{$this->folder}/parts/edit", [
            'obj' => $this->getById($id),
            "restaurants" => Restaurant::where("vendor_id", auth()->guard("vendor")->id())->where("has_menu" , 1)->get(),
            "restaurantMenuCategory" => RestaurantMenuCategory::get(),
            'updateRoute' => route("{$this->route}.update", $id),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'RestaurantCategory');

            if ($oldObj->image) {
                $this->deleteFile($oldObj->image);
            }
        }

        try {
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
}
