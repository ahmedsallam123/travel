<?php

namespace App\Services_v2\vendor;

use App\Models\Bus as ObjModel;
use App\Services_v2\Admin\BusModelService;
use App\Services_v2\Admin\CompanyService;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class BusService extends BaseService
{
    protected string $folder = 'vendor/bus';
    protected string $route = 'buses';
    protected string $busRoute = 'busTimeStore';

    public function __construct(
        ObjModel $objModel,
        protected CompanyService $companyService,
        protected BusModelService $busModelService,
        protected BusChairService $busChairService,
        protected BusTimeService $busTimeService,
        protected CompanySituationService $companyStation,

    ) {
        parent::__construct($objModel);
    }

    public function index($request)
    {

        if ($request->ajax()) {
            $obj = $this->getDataTable();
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
                         <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light addBussTime">
                            <i class="fa fa-clock"></i>
                        </button>
                    ';
                    return $buttons;
                })->editColumn('bus_model_id', function ($obj) {
                    return $obj->busModel->name;
                })->editColumn('company_id', function ($obj) {
                    return $obj->company->name;
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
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
            'companies' => $this->companyService->model->where('vendor_id', auth('vendor')->id())->get(),
            'busModels' => $this->busModelService->model->where('status', 1)->get(),
            'code' => $this->generateCode(),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {


        try {

            $bus = $this->createData($data);
            $bus = $this->getById($bus->id);
            $chairs = $bus->busModel->chairs;
            for ($i = 1; $i <= $chairs; $i++) {
                $this->busChairService->model->create(['bus_id' => $bus->id, 'number' => $i, 'status' => 1]);
            }

            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function busTimeStore($data,$busId): \Illuminate\Http\JsonResponse
    {

        try {

            // check if all arrays have the same length
            if (!count($data['from_time']) == count($data['to_time']) &&
                count($data['from_time']) == count($data['from_day']) &&
                count($data['from_time']) == count($data['to_day']) &&
                count($data['from_time']) == count($data['price']) &&
                count($data['from_time']) == count($data['from_company_situation_id']) &&
                count($data['from_time']) == count($data['to_company_situation_id']))
            {
                return response()->json(['status' => 400, 'message' => trns('The from and to arrays must have the same length.')]);
            }
            $objs = $this->busTimeService->model->where('bus_id', $busId)->get();
            foreach ($objs as $obj) {
                $obj->delete();
            }


            for ($i = 0; $i < count($data['from_time']); $i++) {

                $existingBusTime = $this->busTimeService->model->where([
                    ['bus_id', '=', $busId],
                    ['from_company_situation_id', '=', $data['to_company_situation_id'][$i]],
                    ['to_company_situation_id', '=', $data['from_company_situation_id'][$i]]
                ])->first();


                if ($existingBusTime) {
                    $existingBusTime->update(['price' => $data['price'][$i]]);
                    $this->busTimeService->model->create([
                        'bus_id' => $busId,
                        'from_time' => $data['from_time'][$i],
                        'to_time' => $data['to_time'][$i],
                        'from_day' => $data['from_day'][$i],
                        'to_day' => $data['to_day'][$i],
                        'price' => $data['price'][$i],
                        'from_company_situation_id' => $data['from_company_situation_id'][$i],
                        'to_company_situation_id' => $data['to_company_situation_id'][$i],
                    ]);
                } else {
                    $this->busTimeService->model->create([
                        'bus_id' => $busId,
                        'from_time' => $data['from_time'][$i],
                        'to_time' => $data['to_time'][$i],
                        'from_day' => $data['from_day'][$i],
                        'to_day' => $data['to_day'][$i],
                        'price' => $data['price'][$i],
                        'from_company_situation_id' => $data['from_company_situation_id'][$i],
                        'to_company_situation_id' => $data['to_company_situation_id'][$i],
                    ]);
                }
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
            'companies' => $this->companyService->model->where('vendor_id', auth('vendor')->id())->get(),
            'busModels' => $this->busModelService->model->where('status', 1)->get(),
            'updateRoute' => route("{$this->route}.update", $obj->id),
        ]);
    }

    public function busTimeShow($id)
    {

        $bus_id = $id;
        $companyId = $this->companyService->model->where('id', $this->model->where('id', $bus_id)->first()->company_id);
        $companyStations = $this->companyStation->model->whereIn('company_id', $companyId->pluck('id'))->get();

        return view('vendor.bus.busTime.createBusTime', [
            'storeRoute' => route("{$this->busRoute}", $id),
            'bus' => $this->getById($id),
            'busTimes'=>$this->busTimeService->model->where('bus_id',$id)->get(),
            'companyStations'=>$companyStations
        ]);
    }

    public function company_situation($request)
    {
        $bus_id = $request->bus_id;
        $companyId = $this->companyService->model->where('id', $this->model->where('id', $bus_id)->first()->company_id);
        $companyStation = $this->companyStation->model->whereIn('company_id', $companyId->pluck('id'))->pluck('name', 'id')->toArray();
        $companyStation= count($companyStation) > 0 ?$companyStation:[];


        return response()->json($companyStation);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);
        $busModel = $this->busModelService->getById($data['bus_model_id']);
        if ($data['bus_model_id'] == $oldObj->bus_model_id) {
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } else {
            $this->busChairService->model->where('bus_id', $oldObj->id)->delete();
            $data['code'] = $this->generateCode();
            for ($i = 1; $i <= $busModel->chairs; $i++) {
                $this->busChairService->model->create(['bus_id' => $oldObj->id, 'number' => $i, 'status' => 1]);
                $oldObj->update($data);
            }
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        }

        $check = $this->model->with('busModel')->where('id', $data['bus_model_id'])->get();

        try {
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
}
