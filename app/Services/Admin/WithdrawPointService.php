<?php

namespace App\Services\Admin;

use App\Models\GeneralSetting;
use App\Models\PointHistory;
use App\Models\WithdrawPoint as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;

class WithdrawPointService extends BaseService
{

    protected string $folder = 'admin/withdraw_point';
    protected string $route = 'withdraw_points';


    public function __construct(ObjModel $objModel, protected GeneralSetting $generalSetting,protected PointHistory $pointHistory)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    if ($obj->type == "0") {
                        return '
                                <button class="btn btn-pill btn-success-light approve-btn" data-id="' . $obj->id . '">
                                    <i class="fas fa-check-circle text-success"></i>
                                </button>

                                <button class="btn btn-pill btn-danger-light refuse-btn" data-id="' . $obj->id . '">
                                    <i class="fas fa-times-circle text-danger"></i>
                                </button>
                        ';
                    } elseif ($obj->type == "1") {
                        return "<h5 class='text-success'>approved</h5>";
                    } else {
                        return "<h5 class='text-danger'>refused</h5>";
                    }
                })->editColumn('user_id', function ($obj) {
                    return $obj->user_id ? $obj->user->name : trns('not_available');
                })->addColumn('money', function ($obj) {
                    $point_value = $this->generalSetting->where('key', 'point_value')
                        ->where('guard_name', 'admin')
                        ->first()->value ?? 1;
                    return $obj->points * $point_value;
                })->editColumn('created_at', function ($obj) {
                    return $obj->created_at ? $obj->created_at->format('Y-m-d H:i:s') : trns('not_available');
                })->editColumn('payment_method_id', function ($obj) {
                    return $obj->payment_method_id ? $obj->paymentMethod->name : trns('not_available');
                })
                ->rawColumns(['action', 'image'])
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns('withdraw_points'),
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
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'WithdrawPoint');
        }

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

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'WithdrawPoint');

            if ($oldObj->image) {
                $this->deleteFile($oldObj->image);
            }
        }

        try {
            $oldObj->update($data);
                return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);

        } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => 'حدث خطأ ما.', 'خطأ' => $e->getMessage()]);

        }
    }

    public function approvedWithdraw($request)
    {
        $obj = $this->model->find($request->input('id'));
        $user = $obj->user;
        $user->points = $obj->user->points - $obj->points;
        $user->save();

        $this->pointHistory->create([
            'user_id' => $user->id,
            'points' => $obj->points,
            'reference_table' => 'withdraw_'.$obj->paymentMethod->name,
        ]);


        return $this->updateType($request, '1', 'approved');

    }


    public function refusedWithdraw($request)
    {
        return $this->updateType($request, '2', 'refused');
    }

    
    private function updateType($request, $status, $action)
    {
        try {
            $item = $this->model->find($request->input('id'));

            if (!$item) {
                return response()->json([
                    'status' => 404,
                    'message' => trns('item_not_found')
                ], 404);
            }

            $item->type = $status;
            $item->save();

            // Send Notification
            $data = [
                'title' => 'Withdraw Point',
                'body' => 'Your withdraw operation has been ' . $action,
                'reference_table' => 'withdraw_'.$item->paymentMethod->name,
                'reference_id' => $item->id,
                ];
            $this->sendFcm($data, $item->user_id);



            return response()->json([
                'status' => 200,
                'message' => trns($action . '_successfully')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
