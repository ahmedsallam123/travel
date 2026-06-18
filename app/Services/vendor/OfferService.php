<?php

namespace App\Services\vendor;

use App\Models\Lodge;
use App\Models\Module;
use Carbon\Carbon;
use App\Services\BaseService;
use Yajra\DataTables\DataTables;
use App\Models\Offer as ObjModel;
use App\Models\VendorModule;
use App\Models\VendorOfferPackage;
use App\Models\Company;
use App\Models\Restaurant;
use App\Models\Organization;


class OfferService extends BaseService
{
    protected string $folder = 'vendor/offer';
    protected string $route = 'offersVendor';
    protected string $bladeName = 'offers';


    public function __construct(
        ObjModel $objModel,
        protected VendorOfferPackage $vendorOfferPackage,
        protected Module $module,
        protected VendorModule $vendorModule,
        protected Lodge $lodge,
        protected Company $company,
        protected Restaurant $restaurant,
        protected Organization $organization


    ) {
        parent::__construct($objModel);
    }

    public function index($request)
    {


        if ($request->ajax()) {
            $obj = $this->getAuthDateTable('vendor_id', 'vendor');
            return DataTables::of($obj)
                ->addColumn('action', function ($obj) {
                    $buttons = '
                       <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '">
                                <i class="fas fa-trash"></i>
                            </button>

                    ';
                    return $buttons;
                })->editcolumn('vendor_id', function ($obj) {
                    return $obj->vendor->name;
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj, $obj->to < now());
                })->editColumn('title', function ($obj) {
                    return $obj->getTranslation('title', app()->getLocale());
                })->editColumn('discount', function ($obj) {
                    return $obj->discount . '%';
                })->editColumn('description', function ($obj) {
                    return $this->handleLongText($obj->description, 50);
                })->editColumn('model_type_name', function ($obj) {
                    return getModelType($obj->model_type, $obj->model_id);
                    ;
                })->addColumn("module_type", function ($obj) {
                    $mod_id = getModuleId($obj->model_type);
                    return $this->module->find($mod_id)->getTranslation("name", app()->getlocale());
                })->addColumn("model_type", function ($obj) {
                    return class_basename($obj->model_type);
                })->addColumn("model_name", function ($obj) {
                    $modelClass = $obj->model_type;

                    $model = $modelClass::find($obj->model_id);

                    return $model ? $model->getTranslation("name", app()->getLocale()) : '-';
                })

                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            $mypackage = $this->vendorOfferPackage
                ->where('vendor_id', auth('vendor')->user()->id)
                ->where('status', 1)
                ->where('to', '>=', now()->format('Y-m-d'))
                ?->first();
            if (!$mypackage) {
                return view($this->folder . '.index', [
                    'createRoute' => route($this->route . '.create'),
                    'bladeName' => trns($this->bladeName),
                    'route' => $this->route,
                    'mypackage' => trns('none'),
                    'availableOfferCount' => 0,
                ]);
            }
            $offercount = $this->model
                ->where('vendor_id', auth('vendor')->user()->id)
                ->where('vendor_offer_package_id', $mypackage->id)
                ->whereIn('status', [0, 1])
                ->count();

            return view($this->folder . '.index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->bladeName),
                'route' => $this->route,
                'mypackage' => app()->getLocale() == 'ar'
                    ? 'باقتك الحالية هي ' . ($mypackage ? $mypackage->package->name . '. باقي لك ' . max(1, Carbon::parse($mypackage->to)->diffInDays()) . ' يوم و' . ' ' . ($mypackage->package->offer_count - $offercount) . ' اعلان' : 'لا يوجد')
                    : 'Your current package is ' . ($mypackage ? $mypackage->package->name . ', you have ' . max(1, Carbon::parse($mypackage->to)->diffInDays()) . ' days left and' . ' ' . ($mypackage->package->offer_count - $offercount) . ' offer' : 'No'),
                'availableOfferCount' => $mypackage ? $mypackage->package->offer_count - $offercount : 0,

            ]);
        }
    }

    public function create()
    {

        $lastTo = $this->model->where('vendor_id', auth('vendor')->user()->id)
            ->max('to');

        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'modules' => $this->vendorModule->where('vendor_id', auth('vendor')->user()->id)->get(),
            'lastTo' => $lastTo ? Carbon::parse($lastTo)->addDay()->format('Y-m-d') : now()->format('Y-m-d'),

        ]);
    }

    public function store($data)
    {
        try {
            $data = $this->prepareOfferData($data);

            $vendor_package = $this->getActiveVendorPackage($data['vendor_id']);
            $validation = $this->validateVendorPackage($vendor_package);

            if ($validation !== true) {
                return $validation;
            }

            $data['vendor_offer_package_id'] = $vendor_package->id;

            $this->createData($data);

            return response()->json(['status' => 200, 'message' => trns('Data created successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }

    protected function prepareOfferData($data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'offer');
        }
        $data['vendor_id'] = auth('vendor')->user()->id;
        return $data;
    }

    protected function getActiveVendorPackage($vendorId)
    {
        return $this->vendorOfferPackage
            ->where('vendor_id', $vendorId)
            ->where('status', 1)
            ->where('to', '>=', now()->format('Y-m-d'))
            ->first();
    }

    protected function validateVendorPackage($vendor_package)
    {
        if (!$vendor_package) {
            return response()->json(['status' => 400, 'message' => trns('You do not have an active package. Please purchase a package to create an offer.')]);
        }
        if ($vendor_package->used >= $vendor_package->package->offer_count) {
            return response()->json(['status' => 400, 'message' => trns('You have used all your offers for this package.')]);
        }
        if ($vendor_package->to < now()->format('Y-m-d')) {
            return response()->json(['status' => 400, 'message' => trns('Your package has expired. Please purchase a new package to create an offer.')]);
        }
        return true;
    }

    public function edit($obj)
    {

        $obj['module_id'] = getModuleId($obj->model_type);
        return view("{$this->folder}/parts/edit", [
            'obj' => $obj,
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'modules' => $this->vendorModule->where('vendor_id', auth('vendor')->user()->id)->get(),

        ]);
    }

    public function update($data, $id)
    {
        try {

            $oldObj = $this->getById($id);

            if (isset($data['image'])) {
                $data['image'] = $this->handleFile($data['image'], 'offer');

                if ($oldObj->image) {
                    $this->deleteFile($oldObj->image);
                }
            }
            $data['vendor_id'] = auth('vendor')->user()->id;

            $oldObj['status'] = 0;

            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }





    public function getCategoryModule($request)
    {
        if ($request->module_id == 1) {
            $lodge = $this->lodge->where('vendor_id', auth('vendor')->user()->id)->select('id', 'name')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    'items' => $lodge,
                    'model_type' => Lodge::class,
                    'input_label' => trns('lodge'),
                ]
            ]);
        }

        if ($request->module_id == 2) {
            $company = $this->company->where('vendor_id', auth('vendor')->user()->id)->select('id', 'name')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    'items' => $company,
                    'model_type' => Company::class,
                    'input_label' => trns('Company'),
                ]
            ]);
        }

        if ($request->module_id == 3) {
            $restaurant = $this->restaurant->where('vendor_id', auth('vendor')->user()->id)->select('id', 'name')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    'items' => $restaurant,
                    'model_type' => Restaurant::class,
                    'input_label' => trns('Restaurant'),
                ]
            ]);
        }

        if ($request->module_id == 4) {
            $organization = $this->organization->where('vendor_id', auth('vendor')->user()->id)->select('id', 'name')->get();
            return response()->json([
                'status' => 200,
                'data' => [
                    'items' => $organization,
                    'model_type' => Organization::class,
                    'input_label' => trns('Organization'),
                ]
            ]);
        }
    }
}
