<?php

namespace App\Services_v2\Admin;

use App\Models\Lodge as ObjModel;
use App\Models\Media;
use App\Models\Place;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\CityService;
use App\Services_v2\Admin\FacilityService;
use App\Services_v2\Admin\VendorService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class LodgeService extends BaseService
{
    protected string $folder = 'admin/lodges';
    protected string $route = 'lodges';

    public function __construct(
        protected  Place  $place,
        ObjModel                $objModel,
        protected PlaceService  $placeService,
        protected CityService   $cityService,
        protected VendorService $vendorService,
        protected FacilityService $facilityService
    ) {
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

                    if ($user && $user->can("update_lodge")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_lodge")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('about', function ($obj) {
                    return $this->subStrText($obj->getTranslation('about', app()->getLocale()));
                })->editColumn('stars', function ($obj) {
                    return str_repeat('★', $obj->stars);
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('location', function ($obj) {
                    $url = "https://www.google.com/maps/?q={$obj->location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-primary'>" . trns('view on map') . "</a>";
                })->editColumn('vat', function ($obj) {
                    return $obj->vat . ' %';
                })->editColumn('place_id', function ($obj) {
                    return $obj->place->name;
                })->editColumn('city_id', function ($obj) {
                    return $obj->city->name;
                })->editColumn('vendor_id', function ($obj) {
                    return $obj->vendor->name;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                "places" => $this->place->all(),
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
            'places' => $this->placeService->getAll(),
            'cities' => $this->cityService->getAll(),
            'vendors' => $this->vendorService->model->whereHas('vendor_modules', function ($q) {
                $q->where('module_id', 1);
            })->get(),
            'facilities' => $this->facilityService->model->where('type', 1)->get(),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {
            $dataWithOutFile = $data;
            unset($dataWithOutFile['fileUpload']);
            unset($dataWithOutFile['facility_ids']);

            $dataWithOutFile['status'] = 1;
            $obj = $this->createData($dataWithOutFile);



            if (isset($data['fileUpload'])) {
                foreach ($data['fileUpload'] as $file) {
                    $path = $file->store('uploads/lodges', 'public');
                    $obj->media()->create([
                        'image' => 'storage/' . $path,
                    ]);
                }
            }
            $obj->modelFacilities()->delete();
            foreach ($data['facility_ids'] as $facility_id) {
                $obj->modelFacilities()->create([
                    'facility_id' => $facility_id,
                    'model_type' => 'App\Models\Lodge',
                    'model_id' => $obj->id,
                ]);
            }
            if ($obj) {
                // send notifications to all active users
                $data = [

                    'title' => $obj->getTranslation('name', app()->getLocale()),

                    'body' => 'new hotel added You can view it',
                    'module_id' => 1,
                    'reference_id' => $obj->id,
                    'reference_table' => 'lodges',
                ];
                $this->sendFcm($data);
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
            'storeRoute' => route("{$this->route}.store"),
            'places' => $this->placeService->getAll(),
            'cities' => $this->cityService->getAll(),
            'vendors' => $this->vendorService->getAll(),
            'facilities' => $this->facilityService->model->where('type', 1),
            'modelFacilities' => $obj->modelFacilities->pluck('facility_id')->toArray(),

        ]);
    }

    public function update($data, $id)
    {


        try {
            $obj = $this->getById($id);

            $dataWithOutFile = $data;
            unset($dataWithOutFile['fileUpload']);
            unset($dataWithOutFile['facility_ids']);
            unset($dataWithOutFile['deletedFiles']);


            $this->updateData($id, $dataWithOutFile);


            if (isset($data['deletedFiles'])) {

                if (isset($data['deletedFiles']) && !empty($data['deletedFiles'][0])) {
                    $deletedFiles = json_decode($data['deletedFiles'][0] ?? '[]', true);

                    foreach ($obj->media as $media) {
                        if (in_array(getFile($media->image), $deletedFiles)) {
                            $media->delete();
                        }
                    }
                }
            }

                if (isset($data['fileUpload']) && count($data['fileUpload']) > 0) {
                   foreach ($data['fileUpload'] as $file) {
                    $path = $file->store('uploads/lodges', 'public');
                    $obj->media()->create([
                        'image' => 'storage/' . $path,
                    ]);
                }
                }


            if (isset($data['facility_ids']) && count($data['facility_ids']) > 0) {
                $obj->modelFacilities()->delete();
                foreach ($data['facility_ids'] as $facility_id) {
                    $obj->modelFacilities()->create([
                        'facility_id' => $facility_id,
                        'model_type' => 'App\Models\Lodge',
                        'model_id' => $obj->id,

                    ]);
                }
            }



            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
}
