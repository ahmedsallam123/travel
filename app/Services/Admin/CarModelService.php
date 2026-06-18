<?php

namespace App\Services\Admin;

use App\Models\CarModel as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Route;



class CarModelService extends BaseService
{
    
    protected string $folder = 'admin/car_model';
    protected string $route = 'car_models';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request) 
    {
        if ($request->ajax()) {
            $object = $this->getDataTable();
            return DataTables::of($object)
                ->addColumn('action', function ($object) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';
                    $name = $object->getTranslation('name', app()->getLocale()); 

                    if ($user && $user->can("update_car_model")) {
                        $buttons .= '
                            <button type="button" data-id="' . $object->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }
                    
                    if ($user && $user->can("delete_car_model")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $object->id . '" data-title="' . e($name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }
                    return $buttons;
                    
                })->editColumn('status', function ($object) {
                    return $this->statusDatatable($object);
                })->editColumn('name', function ($object) {
                    return $object->getTranslation('name', app()->getLocale());
                })->editColumn('chairs', function ($object) {
                    if($object->chairs == 0){
                        return '<span class="badge badge-danger">'.trns('No chairs').'</span>';
                    }elseif($object->chairs == 4){
                        return '<span class="badge badge-warning">'.trns('4 chairs').'</span>';
                    }elseif($object->chairs == 7){
                        return '<span class="badge badge-light">'.trns('7 chairs').'</span>';
                    }elseif($object->chairs == 14){
                        return '<span class="badge badge-success">'.trns('14 chairs').'</span>';
                    }

                    return $object->chairs;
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
            
            ]);
        }


        public function store($request)
        {
            $data = $request->only(['chairs', 'status']);
            $data['name'] = $request->input('name');

            try {
            $this->createData($data);
                return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);

            } catch (\Exception $e) {
                    return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
        }


        public function edit($id)
        {
            $object = $this->getById($id);
            if (!$object) {
                return response()->json(['status' => 404, 'message' => trns('Data not found.')]);
            }
            return view("{$this->folder}/parts/edit", [
                'updateRoute' => route("{$this->route}.update", $id),
                'object' => $object,
            ]);
        }


        public function update($request, $id)
        {
            $object = $this->getById($id);
            if (!$object) {
                return response()->json(['status' => 404, 'message' => trns('Data not found.')]);
            }
            $data = $request->only(['chairs', 'status']);
            $data['name'] = $request->input('name');

            try {
                $this->updateData($id, $data);
                    return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);

            } catch (\Exception $e) {
                    return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
            }
        }

}