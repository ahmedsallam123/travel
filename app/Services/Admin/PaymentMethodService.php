<?php

namespace App\Services\Admin;

use App\Models\PaymentMethod as ObjModel;
use App\Services\BaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class PaymentMethodService extends BaseService
{

    protected string $folder = 'admin/payment_method';
    protected string $route = 'payment_methods';


    public function __construct(ObjModel $objModel)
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

                    if ($user && $user->can("update_payment_method")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_payment_method")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })->editColumn('need', function ($obj) {
                    return $obj->need ? '<span class="badge badge-success">'.trns('Ipan').'</span>' : '<span class="badge badge-danger">'.trns('Phone').'</span>';
                })->editColumn('status', function ($obj) {
                    return $this->statusDataTable($obj);
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns('payment methods'),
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

    public function store($data): JsonResponse
    {


        try {
            $this->createData($data);
                return response()->json(['status' => 200, 'message' => trns('added successfully')]);

        } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => trns('an error occurred'), trns('error') => $e->getMessage()]);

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
                return response()->json(['status' => 200, 'message' => trns('updated successfully')]);

        } catch (\Exception $e) {
                return response()->json(['status' => 500, 'message' => trns('an error occurred'), trns('error') => $e->getMessage()]);

        }
    }
}
