<?php

namespace App\Services\Admin;

use App\Models\Suitcase as ObjModel;
use App\Models\SuitcasteTripDate;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;


class SuitcaseService extends BaseService
{

    protected string $folder = 'admin/suitcase';
    protected string $route = 'suitcasesAdmin';


    public function __construct(ObjModel $objModel, protected VendorService $vendorService, protected SuitcasteTripDate $suitcaseTripDates)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editcolumn('vendor_id', function ($obj) {
                    return $obj->vendor_id ? $obj->vendor->name : '';
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('status', function ($obj) {
                    if ($obj->status == 0) {
                        return '
                            <div data-status="pending">
                                <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-success-light acceptBtn">
                                    <i class="fa fa-check"></i> ' . trns('accepted') . '
                                </button>
                                <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-warning-light rejectBtn">
                                    <i class="fa fa-times"></i> ' . trns('rejected') . '
                                </button>
                            </div>
                        ';
                    } elseif ($obj->status == 1) {
                        return '<div data-status="accepted">
                                    <button type="button" class="btn btn-pill btn-success disabled">' . trns('accepted') . '</button>
                                </div>';
                    } else {
                        return '<div data-status="rejected">
                                    <button type="button" class="btn btn-pill btn-danger disabled">' . trns('rejected') . '</button>
                                </div>';
                    }
                })
                ->editColumn('title', function ($obj) {
                    return $obj->getTranslation('title', app()->getLocale());
                })->editColumn('description', function ($obj) {
                    return '<span title="' . $obj->description . '">' . Str::limit($obj->description, 50, '...') . '</span>';
                })->editColumn('discount', function ($obj) {
                    return $obj->discount . ' %';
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
                'bladeName' => trns($this->route),
                'route' => $this->route,
            ]);
        }
    }

    public function suitcaseAccept($request)
    {
        $id = $request->input('ids');
        $suitcase = $this->model->where('id', $id)->where('status', 0)->first();

        if ($suitcase) {
            $suitcase->status = 1;
            $suitcase->save();
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        }
        return response()->json(['status' => 400, 'message' => 'Suitcase not found or already accepted.']);
    }


    public function suitcaseReject($request)
    {
        $id = $request->input('ids');
        $suitcase = $this->model->where('id', $id)->where('status', 0)->first();

        if ($suitcase) {
            $suitcase->status = 2;
            $suitcase->save();
            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        }
        return response()->json(['status' => 400, 'message' => 'Suitcase not found or already rejected.']);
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
