<?php

namespace App\Services_v2\vendor;

use App\Models\Room as ObjModel;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\FacilityService;
use App\Services_v2\Admin\LodgeService;
use Yajra\DataTables\DataTables;

class RoomService extends BaseService
{
    protected string $folder = 'vendor/room';
    protected string $route = 'rooms';

    public function __construct(ObjModel $objModel, protected LodgeService $lodgeService, protected FacilityService $facilityService)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->model->whereHas('lodge', function ($q) {
                $q->where('vendor_id', auth('vendor')->id());
            })->get();
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                        <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . $obj->name . '">
                            <i class="fas fa-trash"></i>
                        </button>
                    ';
                    return $buttons;
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('lodge_id', function ($obj) {
                    return $obj->lodge->getTranslation('name', app()->getLocale());
                })->editColumn('type', function ($obj) {
                    if ($obj->type == 0) {
                        return trns('single (1 person)');
                    } elseif ($obj->type == 1) {
                        return trns('double (2 person)');
                    } elseif ($obj->type == 2) {
                        return trns('triple (3 person)');
                    }
                })->editColumn('recommend_id', function ($obj) {
                    return $obj->recommend_id ? $obj->recommend->getTranslation('name', app()->getLocale()) : trns('none');
                })->escapeColumns([])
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
            'lodges' => $this->lodgeService->model->where('vendor_id', auth('vendor')->id())->get(),
            'facilities' => $this->facilityService->model->where('type', 0)->get(),

        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {
        $allData = $data;
        unset($data['facility_ids']);

        try {

            $obj = $this->createData($data);

            $obj->modelFacilities()->delete();
            foreach ($allData['facility_ids'] as $facility_id) {
                $obj->modelFacilities()->create([
                    'facility_id' => $facility_id,
                    'model_type' => 'App\Models\Room',
                    'model_id' => $obj->id,
                ]);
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
            'lodges' => $this->lodgeService->model->where('vendor_id', auth('vendor')->id())->get(),
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'facilities' => $this->facilityService->model->where('type', 0)->get(),
            'modelFacilities' => $obj->modelFacilities->pluck('facility_id')->toArray(),
        ]);
    }

    public function update($data, $id, $request)
    {



        try {
            $obj = $this->getById($id);

            $facility_ids = $data['facility_ids'];
            unset($data['facility_ids']);
            $obj->update($data);
            if (isset($facility_ids) && count($facility_ids) > 0) {
                $obj->modelFacilities()->delete();
                foreach ($facility_ids as $facility_id) {
                    $obj->modelFacilities()->create([
                        'facility_id' => $facility_id,
                        'model_id' => 'App\Models\Room',
                        'model_type' => $obj->id,
                    ]);
                }
            }
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
    public function recommend($request)
    {
        $name = $request->name;
        $lodge_id = $request->lodge_id;
        $type = $request->type;
        $rooms = $this->model


            ->where('lodge_id', $lodge_id)
            ->where('recommend_id', null)
            ->whereNotIn('id', $this->model->where('recommend_id', '!=', null)->pluck('recommend_id')->toArray())
            ->where('type', $type)
            ->where('name', '!=', $name)

            ->when($request->room_id, function ($q) use ($request) {
                $q->where('id', '!=', $request->room_id);
            })
            ->pluck('name', 'id')->toArray();


        return response()->json($rooms);
    }
}
