<?php

namespace App\Services_v2\Admin;

use App\Models\Company as ObjModel;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\VendorService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;


class CompanyService extends BaseService
{
    protected string $folder = 'vendor/company';
    protected string $route = 'companies';

    public function __construct(ObjModel $objModel, protected VendorService $vendorService,)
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

                    if ($user && $user->can("update_company")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_company")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })->editColumn('location', function ($obj) {
                    $url = "https://www.google.com/maps/?q={$obj->location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-primary'>" . trns('view on map') . "</a>";
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('vendor_id', function ($obj) {
                    return $obj->vendor->name;
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('module_id', function ($obj) {
                    return $obj->module->name;
                })->editColumn('vat', function ($obj) {
                    return $obj->vat . ' %';
                })->editColumn('rule', function ($obj) {
                    return '
                        <button type="button" class="btn btn-primary ruleModel"
                                data-id="'. $obj->id .'"
                                data-name="'. $obj->name .'"
                                data-rule="'. htmlspecialchars($obj->rule, ENT_QUOTES, 'UTF-8') .'"
                                data-bs-toggle="modal"
                                data-bs-target="#dynamicModal">
                            '. trns("show rule") .'
                        </button>
                    ';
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

    public function create()
    {


        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'vendors' => $this->vendorService->model->whereHas('vendor_modules', function ($q) {
                $q->where('module_id', 2);
            })->get(),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {
            if (isset($data['image'])) {
                $data['image'] = $this->handleFile($data['image'], 'Company');
            }

            $data['module_id'] = 2;
            $obj=  $this->createData($data);
            if ($obj) {
                // send notifications to all active users
                $data = [
                    'title' => $obj->getTranslation('name', app()->getLocale()),
                    'body' => 'new company added You can view it',
                    'module_id' => 2,
                    'reference_id' => $obj->id,
                    'reference_table' => 'companies',
                ];
                // $this->sendFcm($data);
            }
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
            'vendors' => $this->vendorService->getAll(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Company');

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
