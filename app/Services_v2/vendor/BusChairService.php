<?php

namespace App\Services_v2\vendor;

use App\Models\BusChair as ObjModel;
use App\Services_v2\Admin\BusModelService;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class BusChairService extends BaseService
{
    protected string $folder = 'vendor/bus_chair';
    protected string $route = 'bus_chairs';

    public function __construct(ObjModel $objModel,  protected BusModelService $busModelService)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                        <button style="display: none;" type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . $obj->name . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    ';
                    return $buttons;
                })->editColumn('bus_id', function ($obj) {

                    return '<span style="background: #9c52fd; border-radius: 5px; padding: 10px;" class="badge ">' . $obj->bus->busModel->name . '</span> ' .
                        '<span  style="background: #fb5454; border-radius: 5px; padding: 10px;" class="badge ">' . $obj->bus->code . '</span>';
                })->editColumn('number', function ($obj) {
                    return '
                        <span style="border-radius: 5px; padding: 10px; display: inline-block;">
                            <strong>Number: ' . $obj->number . '</strong>
                            <i class="fas fa-arrow-right me-2 ms-2"></i>
                            <span style="font-size: 12px; color: #6c757d;">
                                Chairs: ' . $obj->bus->busModel->chairs . '
                            </span>
                        </span>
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
            'buses' => $this->busService->model->whereHas('company', function ($q) {
                $q->where('vendor_id', auth('vendor')->id());
            })->get(),
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        $busModelService = $this->busModelService->getById($data['bus_id']);
        $busModelChairs = $busModelService->chairs;

        $chairs = $data['number'];

        try {
            if ($busModelChairs >= $chairs) {

                $this->createData($data);
                return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
            } else {
                return response()->json(['status' => 250, 'message' => trns('The number of chairs is greater than the number of chairs in the bus model')]);
            }
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function edit($obj)
    {
        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'buses' => $this->busService->model->whereHas('company', function ($q) {
                $q->where('vendor_id', auth('vendor')->id());
            })->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'BusChair');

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
