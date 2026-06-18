<?php

namespace App\Services\Admin;

use App\Models\Media;
use App\Models\Organization as ObjModel;
use App\Models\Vendor;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class OrganizationService extends BaseService
{

    protected string $folder = 'admin/Organization';
    protected string $route = 'Organization';


    public function __construct(protected Vendor $vendor, ObjModel $objModel, protected VendorService $VendorService, protected WayService $WayService)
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

                    if ($user && $user->can("update_organization")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_organization")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;
                })->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('vendor_id', function ($obj) {
                    return $obj->vendor->name ?? '-';
                })->editColumn('way_id', function ($obj) {
                    return $obj->way->name ?? '-';
                })->editColumn('location', function ($obj) {
                    $url = "https://www.google.com/maps/?q={$obj->location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-primary'>" . trns('view on map') . "</a>";
                })->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })->editColumn('about', function ($obj) {
                    $htmlText = $obj->getTranslation('about', app()->getLocale());
                    $plainText = strip_tags($htmlText);

                    return '<div 
                        style="max-width:350px; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:1; overflow:hidden; text-overflow:ellipsis;"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        data-bs-title="'.htmlspecialchars($plainText).'">'.$htmlText.'</div>';
                })->editColumn('rule', function ($obj) {
                    $htmlText = $obj->rule ?? '';
                    $plainText = strip_tags($htmlText);
                    return '<div 
                        style="max-width:350px; display:-webkit-box; -webkit-box-orient:vertical; -webkit-line-clamp:1; overflow:hidden; text-overflow:ellipsis;"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        data-bs-title="'.htmlspecialchars($plainText).'">'.$htmlText.'</div>';
                })
                ->editColumn('logo', function ($obj) {
                    return $this->imageDataTable($obj->logo);
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'createRoute' => route($this->route . '.create'),
                'bladeName' => trns($this->route),
                "vendors" => $this->vendor->pluck("name"),
                'route' => $this->route,
            ]);
        }
    }


    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
            'vendors' => $this->VendorService->getAll(),
            'ways' => $this->WayService->getAll(),
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        try {

            $dataWithoutFiles = $data;
            unset($dataWithoutFiles['files'], $dataWithoutFiles['fileUpload']);

            // Handle logo
            if (isset($data['logo'])) {
                $dataWithoutFiles['logo'] = $this->handleFile($data['logo'], 'uploads/organizations');
            }

            $obj = $this->createData($dataWithoutFiles);


            // Handle files - choose one approach
            if (isset($data['files'])) {
                foreach ($data['files'] as $file) {
                    $obj->media()->create([
                        'image' => $this->handleFile($file, 'uploads/organizations'),
                    ]);
                }
            }


            $obj->modelFacilities()->delete();


            if ($obj) {
                $translatedName = $obj->getTranslation('name', app()->getLocale());
                if (is_array($translatedName)) {
                    $translatedName = implode(' ', $translatedName);
                }

                $this->sendFcm([
                    'title' => $translatedName,
                    'body' => 'new tourism company added You can view it',
                    'module_id' => 4,
                    'reference_id' => $obj->id,
                    'reference_table' => 'organizations',
                ]);
            }

            return response()->json([
                'status' => 200,
                'message' => trns('Data created successfully.')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => trns('Something went wrong.'),
                'error' => $e->getMessage()
            ]);
        }
    }


    public function edit($obj)
    {

        $obj = $this->model->find($obj);
        return view("{$this->folder}/parts/edit", [
            'updateRoute' => route("{$this->route}.update", $obj->id),
            'vendors' => $this->VendorService->getAll(),
            'ways' => $this->WayService->getAll(),
            'obj' => $obj,
        ]);
    }

    
    public function update($data, $id)
    {
        $obj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'Organization');

            if ($obj->image) {
                $this->deleteFile($obj->image);
            }
        }

        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'Organization');

            if ($obj->logo) {
                $this->deleteFile($obj->logo);
            }
        }

        if (isset($data['fileUpload'])) {
            // Delete old media files
            $OrganizationImages = Media::where('modelable_id', $id)->get();

            foreach ($OrganizationImages as $image) {
                $imagePaths = json_decode($image->image, true);

                if (is_array($imagePaths)) {
                    foreach ($imagePaths as $path) {
                        if (Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }
                    }
                }
                $image->delete();
            }

            foreach ($data['fileUpload'] as $file) {
                $path = $file->store('uploads/lodges', 'public');
                $obj->media()->create([
                    'image' => 'storage/' . $path,
                ]);
            }
        }
        unset($data['fileUpload']);

        try {
            // dd($data);
            $obj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => trns('Something went wrong.'),
                trns('error') => $e->getMessage()
            ]);
        }
    }
}
