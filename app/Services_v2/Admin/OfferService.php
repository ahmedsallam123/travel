<?php

namespace App\Services_v2\Admin;

use App\Models\Offer as ObjModel;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;

class OfferService extends BaseService
{
    protected string $folder = 'admin/offer';
    protected string $route = 'offers';

    public function __construct(ObjModel $objModel, protected VendorService $vendorService)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        // dd('here');
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editcolumn('vendor_id', function ($obj) {
                    return $obj->vendor_id ? $obj->vendor->name : '';
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('title', function ($obj) {
                    return $obj->title;
                })->editColumn('description', function ($obj) {
                    return $this->handleLongText($obj->description, 30);
                })->editColumn('discount', function ($obj) {
                    return $obj->discount . ' %';
                })->addColumn('on', function ($obj) {
                    return getModelType($obj->model_type, $obj->model_id);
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
}
