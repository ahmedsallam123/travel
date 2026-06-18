<?php

namespace App\Services\Admin;

use App\Models\Facility as ObjModel;
use App\Models\Facility;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;

class FacilityService extends BaseService
{


    protected string $folder = 'admin/facility';
    protected string $route = 'facilities';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }


    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Facility::query();

            if ($request->has('type') && $request->type !== '' && $request->type !== 'show_all') {
                $query->where('type', $request->type);
            }

            if ($request->has('status') && $request->status !== '' && $request->status !== 'show all') {
                $status = ($request->status === 'active') ? 1 : 0;
                $query->where('status', $status);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("update_facility")) {
                        $buttons .= '
                    <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                        <i class="fa fa-edit"></i>
                    </button>';
                    }

                    if ($user && $user->can("delete_facility")) {
                        $buttons .= '
                    <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                        data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                        <i class="fas fa-trash"></i>
                    </button>';
                    }

                    return $buttons;
                })
                ->editColumn('name', fn($obj) => $obj->getTranslation('name', app()->getLocale()))
                ->editColumn('status', fn($obj) => $this->statusDatatable($obj))
                ->editColumn('image', fn($obj) => $this->imageDataTable($obj->image))
                ->editColumn('type', fn($obj) => $obj->type == 0 ? trns('room') : trns('lodge'))
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        }

        return view($this->folder . '/index', [
            'createRoute' => route($this->route . '.create'),
            'bladeName' => trns($this->route),
            'route' => $this->route,
        ]);
    }




    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Facility');
        }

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
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Facility');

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
