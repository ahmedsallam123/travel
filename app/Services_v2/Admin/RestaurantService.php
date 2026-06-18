<?php

namespace App\Services_v2\Admin;

use App\Models\Restaurant as ObjModel;
use App\Models\Restaurant;
use App\Models\Vendor;
use App\Services_v2\BaseService;
use Google\Service\Books\Category;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class RestaurantService extends BaseService
{
    protected string $folder = 'admin/restaurant';
    protected string $route = 'restaurant';

    public function __construct(
        protected  Vendor $vendorModel,
        ObjModel $objModel,
        protected RestaurantCategoryService $restaurantCategoryService,
        protected VendorService $vendorService
    ) {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
//            dd($obj);
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("update_restaurant")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_restaurant")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })
                ->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })
                ->editColumn('about', function ($obj) {
                    return $this->subStrText($obj->getTranslation('about', app()->getLocale()));
                })
                ->editColumn('vat', function ($obj) {
                    return $obj->vat . ' %';
                })
                ->editColumn('has_menu', function ($obj) {
                    return $obj->has_menu == 1 ? trns('yes') : trns('no');
                })
                ->editColumn('rule', function ($obj) {
                    return '
                        <button type="button" class="btn btn-primary ruleModel"
                                data-id="'. $obj->id .'"
                                data-name="'. $obj->name .'"
                                data-rule="'. htmlspecialchars($obj->rule, ENT_QUOTES, 'UTF-8') .'"
                                data-bs-toggle="modal"
                                data-bs-target="#dynamicModal">
                            '. trns("show rule") .'
                        </button>
                    ';
                })

                ->editColumn("restaurant_category_id" , function($obj) {
                    return $obj->category->name;
                })
                ->editColumn("vendor_id" , function($obj) {
                    return $obj->vendor->name;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                "vendors" => $this->vendorModel->whereHas('restaurants')->pluck("name"),
                "categories" => $this->restaurantCategoryService->model->pluck("name"),
                'route' => $this->route,
            ]);
        }
    }

    public function create()
    {

        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            "vendors" => \App\Models\Vendor::whereHas('vendor_modules', function ($query) {
                            $query->where('module_id', 3);
                        })->get(),
            'restaurantCategories' => $this->restaurantCategoryService->model->where("status", 1)->get(),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {
        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'Restaurant');
        }

        try {
            $obj= $this->createData($data);
            if ($obj) {
                // send notifications to all active users
                $data = [
                    'title' => $obj->getTranslation('name', app()->getLocale()),

                  'body' => 'new restaurant added You can view it',
                    'module_id' => 3,
                    'reference_id' => $obj->id,
                    'reference_table' => 'restaurants',
                ];
                $this->sendFcm($data);
            }
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function edit(Restaurant $restaurant)
    {
        return view("{$this->folder}/parts/edit", [
            'obj' => $restaurant,
            "vendors" => \App\Models\Vendor::whereHas('vendor_modules', function ($query) {
                $query->where('module_id', 3);
            })->get(),
            'restaurantCategories' => $this->restaurantCategoryService->model->apply()->get(),
            'updateRoute' => route("{$this->route}.update", $restaurant->id),
        ]);
    }




    public function update($data, $id)
    {

        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Restaurant');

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
