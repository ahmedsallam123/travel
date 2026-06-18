<?php

namespace App\Services\Admin;
use App\Models\Module as ObjModel;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;

class ModuleService extends BaseService
{

    protected string $folder = 'admin/module';
    protected string $route = 'modules';


    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    
    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);})
                ->addColumn('actions', function ($obj) {
                $editUrl   = route($this->route . '.edit', $obj->id);
                $deleteUrl = route($this->route . '.destroy', $obj->id);

                return '
                    <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                        data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                        <i class="fas fa-trash"></i>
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
            
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'modules');
        }

        try {
            $this->createData($data);
                return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);

        } catch (\Exception $e) {
        return response()->json([
            'status' => 500, 
            'message' => $e->getMessage(), 
            'line' => $e->getLine(),       
            'file' => $e->getFile(),       
        ]);
    }

    }

    public function edit($obj)
    {
        return view("{$this->folder}/parts/edit", [
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'obj' => $obj,
        ]);
    }

    public function update($data, $id): \Illuminate\Http\JsonResponse
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'modules', $oldObj->image);
        }

        try {
            $this->updateData($id, $data);
                return response()->json(['status' => 200, 'message' => "تمت العملية بنجاح"]);

        } catch (\Exception $e) {
        return response()->json([
            'status' => 500, 
            'message' => $e->getMessage(), 
            'line' => $e->getLine(),       
            'file' => $e->getFile(),       
        ]);
        }
    }
}