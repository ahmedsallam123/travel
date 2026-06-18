<?php

namespace App\Services\Admin;

use App\Models\Place;
use App\Models\RestaurantReservation as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class RestaurantReservationService extends BaseService
{

    protected string $folder = 'admin/restaurant_reservation';
    protected string $route = 'RestaurantReservation';


    public function __construct(protected Place $placeModel,ObjModel $objModel,protected  VendorService $vendorService)
    {
        parent::__construct($objModel);
    }

    
    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("update_restaurant_reservation")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_restaurant_reservation")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })
                ->editColumn("user_name" , function ($obj){
                        return $obj->user_name ? $obj->user_name : "-";
                })
                ->editColumn("client_count" , function ($obj){
                        return $obj->client_count ? $obj->client_count : "-";
                })
                ->editColumn("restaurant_id" , function ($obj){
                        return $obj->restaurant_id ? $obj->restaurant->name : "-";
                })
                ->editColumn("total_price" , function ($obj){
                        return $obj->total_price ? $obj->total_price : "-";
                })
                ->editColumn("total_price_after_vat" , function ($obj){
                        return $obj->total_price_after_vat ? $obj->total_price_after_vat : "-";
                })
                ->editColumn("date" , function ($obj){
                        return $obj->date ? $obj->date : "-";
                })
                ->editColumn("process" , function ($obj){
                  return match ((int)$obj->process) {
                    0 => "pending",
                    1 => "process",
                    2 => "completed",
                    default => "unknown" // or throw an exception
                };

                })
                ->editColumn("discount" , function ($obj){
                        return $obj->discount ? $obj->discount : "-";
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                "places" => $this->placeModel->pluck("name"),
                'route' => $this->route,
            ]);
        }
    }

//    public function create()
//    {
//        return view("{$this->folder}/parts/create", [
//            'storeRoute' => route("{$this->route}.store"),
//        ]);
//    }
//
//    public function store($data): \Illuminate\Http\JsonResponse
//    {
//        if (isset($data['image'])) {
//            $data['image'] = $this->handleFile($data['image'], 'RestaurantReseravationDetail');
//        }
//
//        try {
//            $this->createData($data);
//            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
//        } catch (\Exception $e) {
//            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
//        }
//    }
//
//    public function edit($obj)
//    {
//        return view("{$this->folder}/parts/edit", [
//            'obj' => $obj,
//            'updateRoute' => route("{$this->route}.update", $obj->id),
//        ]);
//    }
//
//    public function update($data, $id)
//    {
//        $oldObj = $this->getById($id);
//
//        if (isset($data['image'])) {
//            $data['image'] = $this->handleFile($data['image'], 'RestaurantReseravationDetail');
//
//            if ($oldObj->image) {
//                $this->deleteFile($oldObj->image);
//            }
//        }
//
//        try {
//            $oldObj->update($data);
//            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
//        } catch (\Exception $e) {
//            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
//        }
//    }
}
