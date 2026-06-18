<?php

namespace App\Services_v2\Admin;

use App\Models\WayService as ObjModel;
use App\Models\WayServiceCategory;
use App\Services_v2\Admin\OrganizationService;
use App\Services_v2\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class WayServiceService extends BaseService
{
    protected string $folder = 'admin/wayService';
    protected string $route = 'wayService';

    public function __construct(ObjModel                      $objModel,
                                protected OrganizationService $organizationService,
                                protected WayServiceCategory  $wayServiceCategory
    )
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

                    if ($user && $user->can("update_way_service")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_way_service")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })->editColumn('name', function ($obj) {
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })
                ->editColumn('organization_id', function ($obj) {
                    return $obj->organization->name;
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('price', function ($obj) {
                    return $obj->price ;
                })->editColumn('way_service_category_id', function ($obj) {
                    return $obj->wayServiceCategory?->getTranslation('name', app()->getLocale());
                })->rawColumns(['action'])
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
            'organizations' => $this->organizationService->getAll(),
            'way_services_cats'=>$this->wayServiceCategory->apply()->get(),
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
            'organizations' => $this->organizationService->getAll(),
            'way_services_cats'=>$this->wayServiceCategory->apply()->get(),


        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'WayService');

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
