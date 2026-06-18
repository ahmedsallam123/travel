<?php

namespace App\Services\Admin;

use App\Models\Offer as ObjModel;
use App\Services\BaseService;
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
                    if ($obj->status == 0) {
                        return '
                            <div data-status="pending">
                                <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light offerAcceptBtn">
                                    <i class="fa fa-check"></i> ' . trns('accept') . '
                                </button>
                                <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-warning-light offerRejectBtn">
                                    <i class="fa fa-times"></i> ' . trns('reject') . '
                                </button>
                            </div>
                        ';
                    } elseif ($obj->status == 1) {
                        return '<div data-status="accepted">
                                    <button type="button" class="btn btn-pill btn-success disabled">
                                        <i class="fa fa-check"></i> ' . trns('accepted') . '
                                    </button>
                                </div>';
                    } else {
                        return '<div data-status="rejected">
                                    <button type="button" class="btn btn-pill btn-danger disabled">
                                        <i class="fa fa-times"></i> ' . trns('rejected') . '
                                    </button>
                                </div>';
                    }
                })->editColumn('title', function ($obj) {
                    return $obj->title;
                })->editColumn('description', function ($obj) {
                    return $this->handleLongText($obj->description, 30);
                })->editColumn('discount', function ($obj) {
                    return $obj->discount . ' %';
                })->addColumn('on', function ($obj) {
                    return getModelType($obj->model_type, $obj->model_id);
                })
                ->addColumn('action', function ($obj) {
                    return '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                    data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . $obj->title . '">
                                <i class="fa fa-trash"></i>
                            </button>';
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

    public function updateColumnSelected($request, $column)
    {
        try {
            $value = $request->input('value');
            $ids = $request->input('ids');
            if (is_array($ids) && count($ids)) {
                foreach ($ids as $id) {
                    $obj = $this->getById($id);
                    if ($value !== null) {
                        $obj->{$column} = $value;
                    } else {
                        $obj->{$column} = !$obj->{$column};
                    }
                    $obj->save();
                }
                return response()->json(['status' => 200, 'message' => trns('updated_successfully')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('something_went_wrong')]);
        }
    }
}
