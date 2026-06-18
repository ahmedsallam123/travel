<?php

namespace App\Services_v2\vendor;

use App\Models\Organization;
use App\Models\Organization as ObjModel;
use App\Models\OrganizationHour;
use App\Models\OrganizationHour as ObjHourModel;
use App\Services_v2\BaseService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Services_v2\Admin\VendorService;

class OrganizationHoursService extends BaseService
{
    protected string $folder = 'vendor/Organization';
    protected string $route = 'OrganizationHours';

    public function __construct( protected ObjModel $objModel, protected VendorService $VendorService , protected ObjHourModel $ObjHourModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->objModel->where("vendor_id" , auth("vendor")->id());
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                        <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                            <i class="fa fa-edit"></i>
                        </button>
                          <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light addBussTime">
                            <i class="fa fa-clock"></i>
                        </button>
                    ';
                    return $buttons;
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })
//                ->editColumn('status', function ($obj) {
//                    return $this->statusDatatable($obj);
//                })
                ->editColumn('location', function ($obj) {
                    $url = "https://www.google.com/maps/?q={$obj->location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-primary'>" . trns('view on map') . "</a>";
                })->editColumn('logo', function ($obj) {
                    return $this->imageDataTable($obj->logo);
                })->editColumn('phone', function ($obj) {
                    return $obj->phone;
                })->editColumn('vat', function ($obj) {
                    return $obj->vat;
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
            'vendors' => $this->VendorService->getAll(),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {
        try {
            $dataWithOutimage = $data;
            unset($dataWithOutimage['files']);
            isset($data['logo']) ? $dataWithOutimage['logo'] = $this->handleFile($data['logo'], 'uploads/organizations') : null;

            $obj = $this->createData($dataWithOutimage);

            if (isset($data['files'])) {
                foreach ($data['files'] as $file) {
                    $obj->media()->create([
                        'image' => $this->handleFile($file, 'uploads/organizations'),
                    ]);
                }
            }

            if ($obj) {
                // send notifications to all active users
                $data = [
                    'title' => 'Entertainment',
                    'body' => 'new way added You can view it',
                    'module_id' => 4,
                    'reference_id' => $obj->id,
                    'reference_table' => 'ways',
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
        ]);
    }

    public function update($data, $id)
    {

        try {
            $dataWithOutimage = $data;
            unset($dataWithOutimage['files']);
            isset($data['logo']) ? $dataWithOutimage['logo'] = $this->handleFile($data['logo'], 'Organization') : null;
            $obj = $this->updateData($id , $dataWithOutimage);

            if (isset($data['files'])) {
                foreach ($data['files'] as $file) {
                    $obj->media()->create([
                        'image' => $this->handleFile($file, 'organization'),
                    ]);
                }
            }
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }


    public function OrganizationTimeShow($organization_id)
    {
        $organization = Organization::findOrFail($organization_id);
        $times = $organization->times;
        return view('vendor.Organization.organizationTime.createOrganizationTime', [
            "times" => $times,
            "organization" => $organization,
            'updateUrl' => route('OrganizationTimeUpdate', $organization_id)
        ]);
    }



    public function OrganizationTimeUpdate(Request $request, $organization_id)
    {

        $organization = Organization::find($organization_id);
        $organization->times()->delete();


        foreach ($request->from_time as $index => $from_time) {
            OrganizationHour::create([
                'organization_id' => $organization_id,
                'from' => $from_time,
                'to' => $request->to_time[$index],
                'fromDay' => $request->from_day[$index],
                'toDay' => $request->to_day[$index],
            ]);
        }

        return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
    }


}
