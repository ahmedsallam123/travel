<?php

namespace App\Services\Admin;

use App\Models\Coupon as ObjModel;
use App\Models\Module;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class CouponService extends BaseService
{
    
    protected string $folder = 'admin/coupon';
    protected string $route = 'coupons';

    public function __construct(ObjModel $objModel, protected Module $module)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        // dd($request->ajax());

        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';

                    if ($user && $user->can("delete_coupon")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;
                })->editColumn('used', function ($obj) {
                    return $obj->used > 0 ? '<span class="badge badge-danger">' . $obj->used . '</span>' : '<span class="badge badge-success">' . $obj->used . '</span>';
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

    public function create()
    {

        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'module' => $this->module->get(),
            'code' => $this->generateCode(),
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {
            $this->createData($data);
                return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);

        } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }


    public function edit($obj)
    {
        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'module' => $this->module->get(),

        ]);
    }


    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
                $data['image'] = $this->handleFile($data['image'], 'Coupon');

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
