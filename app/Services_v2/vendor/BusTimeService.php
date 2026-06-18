<?php

namespace App\Services_v2\vendor;

use App\Models\BusTime as ObjModel;
use App\Services_v2\Admin\CompanyService;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class BusTimeService extends BaseService
{
    protected string $folder = 'vendor/bus_time';
    protected string $route = 'busTime';
    protected string $all_bus_time = 'all_bus_time';

    public function __construct(
        ObjModel $objModel,
        protected CompanyService $companyService,
        protected CompanySituationService $companyStation
    ) {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->busService->model->whereHas('company', function ($q) {
                $q->where('vendor_id', auth('vendor')->id());
            });
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light addBtn2">
                            <i class="fa fa-plus"></i>
                        </button>

                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-danger-light editBtn">
                           <i class="fa fa-eye"></i>
                        </button>
                    ';
                    return $buttons;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                'route' => $this->route,
                'all_bus_time' => $this->all_bus_time,
            ]);
        }
    }

    public function create()
    {

        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'buses' => $this->busService->model->whereHas('company', function ($q) {
                $q->where('vendor_id', auth('vendor')->id());
            })->get()
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {

            $test = $this->createData($data);
            dd($test);
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }





    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'BusTime');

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
