<?php

namespace App\Services\Admin;

use App\Models\Module;

namespace App\Services\Admin;

use App\Http\Controllers\Admin\VendorController;
use App\Http\Middleware\Custom\vendor;
use App\Models\Bus;
use App\Models\Organization;
use App\Models\Company;
use App\Models\Lodge;
use App\Models\OrganizationReservation;
use App\Models\Restaurant;
use App\Models\RestaurantReservation;
use App\Models\Room;
use App\Models\Vendor as ObjModel;
use App\Models\VendorModule;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Yajra\DataTables\DataTables;

class VendorService extends BaseService
{
    protected string $folder = 'admin/vendor';
    protected string $route = 'vendors';

    public function __construct(protected Lodge $lodge, protected Room  $room, protected RestaurantReservation $restaurantReservation, protected Bus $bus, protected OrganizationReservation $organizationReservation, protected  Lodge $lodgeModel, protected Restaurant $restaurant, protected  Company $companyModel, protected Organization $organizationModel, protected ObjModel $objModel, protected VendorModule $vendorModule, protected ModuleService $moduleService)
    {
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

                    if ($user && $user->can("update_vendor")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_vendor")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }
                    $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light detailsBtn">
                            <i class="fa fa-eye"></i>
                        </button>
                    ';


                    return $buttons;
                })->editcolumn('status', function ($obj) {

                    return $this->statusDatatable($obj);
                })->editcolumn('image', function ($obj) {

                    return $this->imageDataTable($obj->image);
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


    public function showDetails($id)
    {
        try {
            $organizationReservationCount = 0;
            $BussCount = 0;

            $organizationCount = $this->organizationModel->where("vendor_id", $id)->count();
            $wayIds = $this->organizationModel->where("vendor_id", $id)
                ->with('way')
                ->get()
                ->pluck('way.id')
                ->filter()
                ->values()
                ->toArray();
            if (!empty($wayIds)) {
                $organizationReservationCount = $this->organizationReservation
                    ->whereIn("way_service_id", $wayIds)
                    ->count();
            }
            //            company counts
            $companyCount = $this->companyModel->where("vendor_id", $id)->count();
            $bus_count = 1;
            $companiesWithBusCount = $this->companyModel->where("vendor_id", $id)
                ->withCount('bus')
                ->get();

            $bus_count = $companiesWithBusCount->sum('bus_count');

            $busIds = $companiesWithBusCount->pluck('id')->toArray();

            //            restaurant count
            $restaurantCount = $this->restaurant->where("vendor_id", $id)->count();

            $reservations_count = $this->restaurant->where("vendor_id", $id)
                ->withCount("reservations")
                ->get()
                ->sum("reservations_count");
            $restaurantsId = $this->restaurant->where("vendor_id", $id)
                ->has('reservations')
                ->pluck('id')
                ->toArray();
            $retaurantReservationCount = $this->restaurantReservation->whereIn("restaurant_id", $restaurantsId)->count();



            //            lodge
            $lodgeCount = $this->lodgeModel->where("vendor_id", $id)->count();

            $rooms = $this->lodgeModel->where("vendor_id", $id)
                ->withCount('rooms')
                ->get()
                ->sum('rooms_count');
            $lodgeIds = $this->lodgeModel->where("vendor_id", $id)
                ->has('rooms')
                ->pluck('id')
                ->toArray();
            $rooms = $this->room->whereIn("lodge_id", $lodgeIds)->count();

            $vendor = $this->objModel->with('vendor_modules.module')->find($id);
            $lodges = $this->lodgeModel->where('vendor_id', $id)->get();
            $organizations = $this->organizationModel->where('vendor_id', $id)->get();

            return view('admin.vendor.parts.showDetails', [
                'organizationCount' => $organizationCount,
                'companyCount' => $companyCount,
                'restaurantCount' => $restaurantCount,
                'lodgeCount' => $lodgeCount,
                'organizationReservationCount' => $organizationReservationCount,
                'BussCount' => $bus_count,
                'retaurantReservationCount' => $retaurantReservationCount,
                'vendorId' => $id,
                'rooms' => $rooms,
                'vendor' => $vendor,
                'lodges' => $lodges,
                'organizations' => $organizations
            ]);
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Failed to load vendor details: ' . $e->getMessage(), [
                'vendor_id' => $id,
                'exception' => $e
            ]);

            return back()->with('error', 'Failed to load vendor details. Please try again.');
        }
    }
    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'moduleService' => $this->moduleService->model->whereNot('id', 6)->select('id', 'name')->get(),
            'storeRoute' => route("{$this->route}.store"),
        ]);
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Vendor');
        }
        $data['username'] = $this->generateUsername($data['name']);
        $data['password'] = Hash::make($data['password']);

        try {
            $dataWithoutSelectLodgeId = $data;
            unset($dataWithoutSelectLodgeId['module_id']);
            $obj = $this->createData($dataWithoutSelectLodgeId);


            foreach ($data['module_id'] as $module_id) {
                $obj->vendor_modules()->create([
                    'vendor_id' => $obj->id,
                    'module_id' => $module_id,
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
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'vendorModules' => $obj->vendor_modules->pluck('module_id')->toArray(),
            'moduleService' => $this->moduleService->model->whereNot('id', 6)->select('id', 'name')->get(),
        ]);
    }

    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Vendor');

            if ($oldObj->image) {
                $this->deleteFile($oldObj->image);
            }
        }

        if (isset($data['password']) && $data['password'] != null) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        // Remove module_id from data to avoid updating non-existent column
        $moduleIds = $data['module_id'];
        unset($data['module_id']);

        // Update vendor_modules
        $oldObj->vendor_modules()->delete();
        foreach ($moduleIds as $module_id) {
            $oldObj->vendor_modules()->create([
                'vendor_id' => $oldObj->id,
                'module_id' => $module_id,
            ]);
        }

        try {
            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    public function getVendorsByModule($moduleId)
    {
        return \App\Models\Vendor::whereHas('vendor_modules', function ($query) use ($moduleId) {
            $query->where('module_id', $moduleId);
        })->get();
    }
}
