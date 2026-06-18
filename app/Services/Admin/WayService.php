<?php

namespace App\Services\Admin;

use App\Models\Way as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class WayService extends BaseService
{

    protected string $folder = 'admin/way';
    protected string $route = 'ways';


    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }


    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->model->query();

            if ($request->has('statusSelection') && $request->statusSelection !== '' && $request->statusSelection !== 'show_all') {
                $status = ($request->statusSelection === 'active') ? 1 : 0;
                $query->where('status', $status);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("update_way")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_way")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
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
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'uploads/Way');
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
            $data['image'] = $this->handleFile($data['image'], 'uploads/Way');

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
