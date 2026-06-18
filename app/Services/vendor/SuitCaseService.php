<?php

namespace App\Services\vendor;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use App\Models\Suitcase as ObjModel;
use App\Models\SuitcasteTripDate;
use App\Services\Admin\VendorService;


class SuitCaseService extends BaseService
{
    protected string $folder = 'vendor/suitcases';
    protected string $route = 'suitcaseVendor';
    protected string $bladeName = 'suitcases';


    public function __construct(ObjModel $objModel, protected VendorService $vendorService, protected SuitcasteTripDate $suitcaseTripDates)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {


        if ($request->ajax()) {
            
            $obj = $this->getAuthDateTable('vendor_id', 'vendor');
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
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('title', function ($obj) {
                    return $obj->getTranslation('title', app()->getLocale());
                })->editColumn(
                    'description',
                    fn($obj) => '<span class="btn btn-sm body-span-msg" data-body="' . $obj->description . '">' . Str::limit($obj->description, 50) . '</span>'

                )->editColumn(
                    'rule',
                    fn($obj) => '<span class="btn btn-sm body-span-msg" data-body="' . $obj->rule . '">' . Str::limit($obj->rule, 50) . '</span>'

                )->editColumn('discount', function ($obj) {
                    return $obj->discount . '%';
                })->editColumn('status', function ($obj) {
                    if ($obj->status == 0) {
                        return '<span class="badge badge-warning" >' . trns('pending') . '</span>';
                    } else if ($obj->status == 1) {
                        return '<span class="badge badge-success" >' . trns('accepted') . '</span>';
                    } else {
                        return '<span class="badge badge-danger">' . trns('rejected') . '</span>';
                    }
                })->addColumn(
                    'Travel_Schedules',
                    fn($obj) => '<button type="button" class="btn btn-primary TravelScheduleBtn" data-id="' . $obj->id . '">' . trns('Travel_Schedule') . '</button>'
                )
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '.index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->bladeName),
                'route' => $this->route,
            ]);
        }
    }

    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'vendors' => $this->vendorService->getAll(),
        ]);
    }

    public function store($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'suitcase');
        }

        $data['vendor_id'] = auth('vendor')->user()->id;

        $obj = $this->createData(Arr::except($data, [
            'subscriber_counts',
            'start_dates',
        ]));

        for ($index = 0; $index < count($data['subscriber_counts']); $index++) {
            $obj->suitcaseTripDates()->create([
                'from' => $data['start_dates'][$index],
                'to' => Carbon::parse($data['start_dates'][$index])->addDays($data['night_count']),
                'subscriber_count' => $data['subscriber_counts'][$index],
            ]);
        }

        return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
    }

    public function edit($obj)
    {
        $statusMessage = null;
        $dateMessage = null;

        if ($obj->status == 1) {
            $statusMessage = trns('The suitcase has already been accepted, you cannot edit it.');
        }

        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'statusMessage' => $statusMessage,
            'dateMessage' => $dateMessage,
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        try {
            if (isset($data['image'])) {
                $data['image'] = $this->handleFile($data['image'], 'suitcase');

                if ($oldObj->image) {
                    $this->deleteFile($oldObj->image);
                }
            }

            $data['status'] = 0;

            $oldObj->update(Arr::except($data, [
                'subscriber_counts',
                'start_dates',
                'night_count',
                'trip_ids',
            ]));

            $existingDateIds = $oldObj->suitcaseTripDates()->pluck('id')->toArray();
            $newDateIds = $data['trip_ids'] ?? [];

            for ($i = 0; $i < count($data['subscriber_counts']); $i++) {
                $tripId = $data['trip_ids'][$i] ?? null;
                $from = $data['start_dates'][$i];
                $to = Carbon::parse($from)->addDays((int) $data['night_count']);
                $count = $data['subscriber_counts'][$i];

                if ($tripId) {
                    $tripDate = $oldObj->suitcaseTripDates()->find($tripId);
                    if ($tripDate) {
                        $tripDate->update([
                            'from' => $from,
                            'to' => $to,
                            'subscriber_count' => $count,
                        ]);
                    }
                } else {
                    $oldObj->suitcaseTripDates()->create([
                        'from' => $from,
                        'to' => $to,
                        'subscriber_count' => $count,
                    ]);
                }
            }

            $toDelete = array_diff($existingDateIds, $newDateIds);
            $oldObj->suitcaseTripDates()->whereIn('id', $toDelete)->delete();


            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => trns('Something went wrong.'),
                trns('error') => $e->getMessage(),
            ]);
        }
    }



    public function destroy($id)
    {
        try {
            $obj = $this->getById($id);
            if ($obj->image) {
                $this->deleteFile($obj->image);
            }
            if ($obj->status == 1) {
                return response()->json(['status' => 400, 'message' => trns('You cannot delete an accepted suitcase.')]);
            }
            $obj->delete();
            return response()->json(['status' => 200, 'message' => trns('Data deleted successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function suitcaseTravelSchedule($request)
    {
        $id = $request->input('id');
        $suitCaseTravel = $this->suitcaseTripDates->where('suitcase_id', $id)->get();
        $suitCaseTravel->map(function ($item) {
            $item['night_count'] = $item->suitcase->night_count;
        });
        return response()->json([
            'status' => 200,
            'data' => $suitCaseTravel,
            'message' => trns('Data retrieved successfully.')
        ]);
    }
}
