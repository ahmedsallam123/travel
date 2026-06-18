<?php

namespace App\Services_v2\vendor;

use App\Models\OrganizationReservation as ObjModel;
use App\Services_v2\Admin\VendorService;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class OrganizationReservationService extends BaseService
{
    protected string $folder = 'vendor/OrganizationReservation';
    protected string $route = 'VendorOrganization_reservations';

    public function __construct(protected ObjModel $objModel, protected VendorService $vendorService)
    {
        parent::__construct($objModel);
    }


    public function index($request)
    {
        if ($request->ajax()) {

            $vendor_id = auth("vendor")->user()->id;
            $obj = $this->objModel::with(['wayService.organization'])
                ->whereHas('wayService.organization', function($query) use ($vendor_id) {
                    $query->where('vendor_id', $vendor_id);
                })
                ->get();

            return DataTables::of($obj)
                ->editColumn('user_name', function ($obj) {
                    return $obj->user_name;
                })->editColumn('client_count', function ($obj) {
                    return $obj->client_count;
                })->editColumn('way_service_id', function ($obj) {
                    return $obj->wayService->name;
                })->addColumn('total_price', function ($obj) {
                    return $obj->total_price;
                })->addColumn('discount', function ($obj) {
                    return $obj->discount;
                })->addColumn('total_price_after_vat', function ($obj) {
                    return $obj->total_price_after_vat;
                })->addColumn('process', function ($obj) {
                    return $obj->process == 0 ?"pending" : ($obj->process == 1 ? "processing" : "completed");
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
//                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                'route' => $this->route,
            ]);
        }
    }


}
