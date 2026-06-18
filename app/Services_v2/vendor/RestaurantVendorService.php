<?php

namespace App\Services_v2\vendor;

use App\Models\Restaurant;
use App\Models\Restaurant as ObjModel;
use App\Models\RestaurantHours as HoursModel;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;


class RestaurantVendorService extends \App\Services\BaseService
{

    protected string $folder = 'vendor/restaurant';
    protected string $route = 'vendorRestaurants';
    protected string $bladeName = 'restaurant';
    public function __construct( ObjModel $objModel , protected HoursModel $HoursModel)
    {
        parent::__construct($objModel);
    }
    public function index(Request $request)
    {
        if ($request->ajax()) {
//            $obj = $this->getDataTable();
            $obj = Restaurant::where("vendor_id" , auth()->guard("vendor")->user()->id)->get();
            return DataTables::of($obj)
                ->addColumn('updateDate', function ($obj) {
                    $buttons = '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>

                    ';
                    return $buttons;
                })
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })
                ->editColumn('about', function ($obj) {
                    return str::limit($obj->getTranslation('about', app()->getLocale()), 50);
                })
                ->editColumn('location', function ($obj) {
                    return'
                        <a href="https://www.google.com/maps/?q=' . $obj->location . '" target="_blank" class="btn btn-primary">' . trns('view on map') . '</a>
                       ';
                })
                 ->editColumn('has_menu', function ($obj) {
                    return $obj->has_menu == 1 ? trns('yes') : trns('no');
                })
                 ->editColumn('vat', function ($obj) {
                    return $obj->vat . "%";
                })
                 ->editColumn('rule', function ($obj) {
                     return '
                         <button type="button" class="btn btn-primary openModal" id="openModal"
                                data-id="'. $obj->id .'"
                                data-rule="{{'. $obj->rule.'}}"
                                data-bs-toggle="modal"
                                data-bs-target="#dynamicModal">
                                    '.trns("show rule") .'
                        </button>
                     ';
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

    public function RestaurantTimeShow($id)
    {
        return view($this->folder . '/RestaurantTime/createRestaurantTime', [
            'id' => $id,
            "restaurantHours" => $this->HoursModel->where("restaurant_id" , $id)->get(),
            "restaurantId" => $id,
            'storeRoute' => route("RestaurantTimeStore" , $id),
        ]);
    }

    public function RestaurantTimeStore($id, Request $request)
    {
        try {

            $restaurantId = $request->restaurant_id;

            $existingRecord = $this->HoursModel::where('restaurant_id', $restaurantId)->get();

            foreach ($existingRecord as $record) {
                $record->delete();
            }

            foreach ($request->from as $key => $fromTime) {

                    $this->HoursModel::create([
                        'restaurant_id' => $restaurantId,
                        'from' => $fromTime,
                        'to' => $request->to[$key],
                        'fromDay' => $request->fromDay[$key],
                        'toDay' => $request->toDay[$key],
                    ]);
            }

            return response()->json(['status' => 200, 'message' => trns('good boy.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), 'error' => $e->getMessage()]);
        }
    }





}
