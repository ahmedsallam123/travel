<?php

namespace App\Services_v2\vendor;

use App\Models\WayService as ObjModel;
//use App\Services_v2\vendor\Organization;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class WayServiceService extends BaseService
{
    protected string $folder = 'vendor/way_service';
    protected string $route = 'VendorWayService';

    public function __construct(protected ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        $vendor_id = auth("vendor")->user()->id;

        if ($request->ajax()) {
            $obj = $this->objModel->whereHas("organization", function ($query) use ($vendor_id) {
                $query->where("vendor_id", $vendor_id);
            })->get();
            return DataTables::of($obj)
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })
                ->editColumn('organization_id', function ($obj) {
                    return $obj->organization->name;
                })->editColumn('price',function ($obj){
                    return $obj->price . ' EGP';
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

}
