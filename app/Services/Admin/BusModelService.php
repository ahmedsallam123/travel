<?php

namespace App\Services\Admin;

use App\Models\BusModel as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class BusModelService extends BaseService
{
    
    protected string $folder = 'admin/bus_model';
    protected string $route = 'bus_models';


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

                    if ($user && $user->can("update_bus")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_bus")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('chairs', function ($obj) {
                    if($obj->chairs == 0){
                        return '<span class="badge badge-danger">'.trns('No chairs').'</span>';
                    }elseif($obj->chairs == 4){
                        return '<span class="badge badge-warning">'.trns('4 chairs').'</span>';
                    }elseif($obj->chairs == 14){
                        return '<span class="badge badge-light">'.trns('14 chairs').'</span>';
                    }elseif($obj->chairs == 20){
                        return '<span class="badge badge-info">'.trns('20 chairs').'</span>';
                    }elseif($obj->chairs == 30){
                        return '<span class="badge badge-success">'.trns('30 chairs').'</span>';
                    }elseif($obj->chairs == 40){
                        return '<span class="badge badge-primary">'.trns('40 chairs').'</span>';
                    }elseif($obj->chairs == 50){
                        return '<span class="badge badge-secondary">'.trns('50 chairs').'</span>';
                    }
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
            $data['image'] = $this->handleFile($data['image'], 'BusModel');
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
            $data['image'] = $this->handleFile($data['image'], 'BusModel');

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
