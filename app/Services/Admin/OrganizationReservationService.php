<?php

namespace App\Services\Admin;

use App\Models\Media;
use App\Models\OrganizationReservation as ObjModel;
use App\Models\Vendor;
use App\Services\BaseService;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class OrganizationReservationService extends BaseService
{

    protected string $folder = 'admin/OrganizationReservation';
    protected string $route = 'organization_reservations';


    public function __construct(ObjModel $objModel , protected Vendor $vendor)
    {
        parent::__construct($objModel);
    }

    
    public function index($request)
    {
        if ($request->ajax()) {

            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn('user_name', function ($obj) {
                    return $obj->user_name;
                })->editColumn('client_count', function ($obj) {
                    return $obj->client_count;
                })->editColumn('way_service_id', function ($obj) {
                    return $obj->wayService->name;
                })->addColumn('vendor_id', function ($obj) {
                    return $obj->wayService->organization->vendor->name;
                })->addColumn('total_price', function ($obj) {
                    return $obj->total_price;
                })->addColumn('discount', function ($obj) {
                    return $obj->discount ? $obj->discount.'%' : "";
                })->addColumn('total_price_after_vat', function ($obj) {
                    return $obj->total_price_after_vat;
                })->editColumn('process', function ($obj) {
                    if ($obj->process == 0) {
                        return '<button class="btn btn-sm btn-info">' . trns("Pending") . '</button>';
                    } elseif ($obj->process == 1) {
                        return '<button class="btn btn-sm btn-warning">' . trns("Processing") . '</button>';
                    }elseif ($obj->process == 2) {
                        return '<button class="btn btn-sm btn-success">' . trns("completed") . '</button>';
                    }
                    else {
                        return '<button class="btn btn-sm btn-danger">' . trns("cancelled") . '</button>';
                    }                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
//                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                "vendors" => $this->vendor->pluck("name"),
                'route' => $this->route,
            ]);
        }
    }

}
