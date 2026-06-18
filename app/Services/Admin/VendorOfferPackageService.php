<?php

namespace App\Services\Admin;

use App\Models\VendorOfferPackage as ObjModel;
use App\Services\BaseService;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;

class VendorOfferPackageService extends BaseService
{
    protected string $folder = 'admin/vendor_offer_package';
    protected string $route = 'vendor_offer_packages';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                // ->addColumn('action', function ($obj) {
                //     $now = Carbon::now()->format('Y-m-d');

                //     if ($obj->status == 1) {
                //         if ($obj->to < $now) {
                //             return '<button type="button" class="btn btn-pill btn-warning-light disabled">منتهي</button>';
                //         } else {
                //             return '<button type="button" class="btn btn-pill btn-success-light disabled">تم التفعيل</button>';
                //         }
                //     }

                //     if ($obj->status == 2) {
                //         return '<button type="button" class="btn btn-pill btn-danger-light disabled">تم الرفض</button>';
                //     }
                //     if ($obj->status == 4) {
                //         return '<button type="button" class="btn btn-pill btn-secondary-light disabled">تم الغاء</button>';
                //     }

                //     return '
                //     <button type="button" data-id="' . $obj->id . '" data-status="1" class="btn btn-pill btn-success-light changeStatusPackage">
                //         <i class="fa fa-check"></i>
                //     </button>
                //     <button type="button" data-id="' . $obj->id . '" data-status="2" class="btn btn-pill btn-danger-light changeStatusPackage">
                //         <i class="fa fa-times"></i>
                //     </button>
                // ';
                // })
                ->addColumn('package_id', function ($obj) {
                    return $obj->package->name ?? '';
                })
                ->editColumn('vendor_id', function ($obj) {
                    return $obj->vendor->name ?? '';
                })
                ->editColumn("paid_price", function ($obj) {
                    
                    return $obj->package->discount != 0 ? $obj->price - ($obj->price / $obj->package->discount) : $obj->price;
                })
                ->editColumn('status', function ($obj) {
                    return $obj->status == 0
                        ? '<span class="badge bg-info">pending</span>'
                        : ($obj->status == 1
                            ? '<span class="badge bg-success">accepted</span>'
                            : ($obj->status == 2
                                ? '<span class="badge bg-danger">rejected</span>'
                                : '<span class="badge bg-warning">expired</span>'));
                })
                ->editColumn('from', function ($obj) {
                    return $obj->from ?? '';
                })
                ->editColumn('to', function ($obj) {
                    return $obj->to ?? '';
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns('Vendor_Offer_Package'),
                'route' => $this->route,
            ]);
        }
    }


    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {
            $this->createData($data);
            return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'حدث خطأ ما.', 'خطأ' => $e->getMessage()]);
        }
    }

    public function edit($obj)
    {
        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);



        try {
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => 'حدث خطأ ما.', 'خطأ' => $e->getMessage()]);
        }
    }

    public function changeStatusPackage($request)
    {
        $id = $request->id;
        $newStatus = $request->status;

        if (!in_array($newStatus, [1, 2])) {
            return response()->json(['status' => 400, 'message' => "حالة غير صالحة."]);
        }

        $obj = $this->getById($id);

        if (!$obj) {
            return response()->json(['status' => 404, 'message' => "العرض غير موجود"]);
        }

        if ($obj->status != 0) {
            return response()->json([
                'status' => 403,
                'message' => "لا يمكن تعديل حالة العرض لأنه ليس في وضع الانتظار."
            ]);
        }

        $oldStatus = $obj->status;
        $obj->status = $newStatus;
        $obj->save();

        $statusNames = [
            0 => 'pending',
            1 => 'accepted',
            2 => 'rejected',
            3 => 'expired',
            4 => 'cancelled',
        ];

        $oldStatusName = $statusNames[$oldStatus] ?? 'unknown';
        $newStatusName = $statusNames[$newStatus] ?? 'unknown';

        return response()->json([
            'status' => 200,
            'message' => "تم تغيير الحالة من {$oldStatusName} إلى {$newStatusName} بنجاح"
        ]);
    }
}
