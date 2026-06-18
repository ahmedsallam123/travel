<?php

namespace App\Services\Admin;

use App\Models\Service;
use App\Models\SubService as ObjModel;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class SubServiceService extends BaseService
{


    protected string $folder = 'admin/sub_service';
    protected string $route = 'sub_services';
    protected $serviceModel ;
    public function __construct(ObjModel $objModel , protected ServiceService   $serviceService)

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

                    if ($user && $user->can("update_sub_service")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                            </button>';
                    }

                    if ($user && $user->can("delete_sub_service")) {
                        $buttons .= '
                            <button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                                data-bs-target="#delete_modal" data-id="' . $obj->id . '" data-title="' . e($obj->name) . '">
                                <i class="fas fa-trash"></i>
                            </button>';
                    }

                    return $buttons;

                })
                ->editColumn('title', function ($obj) {
                    return $obj->getTranslation("title" , app()->getLocale());
                })
                ->editColumn('description', function ($obj) {
                    return $this->handleLongText($obj->getTranslation('about', app()->getLocale()), 50);
                })
                ->editColumn('status', function ($obj) {
                    return $this->statusDatatable($obj);
                })
                ->editColumn("logo", function ($obj) {
                    return $this->imageDataTable($obj->logo);
                })
                ->editColumn("location", function ($obj) {
                    $url = "https://www.google.com/maps/?q={$obj->location}";
                    return "<a href='{$url}' target='_blank' class='btn btn-primary'>" . trns('view on map') . "</a>";
                })
                ->editColumn("whatsapp", function ($obj) {
                    if ($obj->whatsapp) {
                        $cleanPhone = preg_replace('/[^0-9]/', '', $obj->whatsapp);
                        $whatsappUrl = "https://wa.me/{$cleanPhone}";
                        return '<a href="'.$whatsappUrl.'" target="_blank" class="btn btn-success btn-sm whatsapp-btn">
                          <i class="fab fa-whatsapp"></i> Chat
                        </a>';
                    }
                    return '-';
                })
                ->editColumn("phone", function ($obj) {
                    return $obj->phone;
                })
                ->editColumn('created_at', function ($obj) {})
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
            "services" => $this->serviceService->model->apply()->get(),
            'storeRoute' => route("{$this->route}.store"),
            'whatsappNumber' => config('app.whatsapp_number'),
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {
        $data["status"] = 1;
        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'SubService');
        }

        try {
            $fileUpload = $data['fileUpload'] ?? null;
            if (isset($data['fileUpload'])) {
                unset($data['fileUpload']);
            }

            $obj = $this->createData($data);

            if ($fileUpload) {
                foreach ($fileUpload as $file) {
                    $path = $file->store('uploads/sub_service', 'public');
                    $obj->media()->create([
                        'image' => 'storage/' . $path,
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
            "services" => $this->serviceService->model->apply()->get(),
            'updateRoute' => route("{$this->route}.update", $obj->id),
        ]);
    }


    
    public function update($data, $id)
    {
        $oldObj = $this->getById($id);

        if (isset($data['logo'])) {
            $data['logo'] = $this->handleFile($data['logo'], 'SubService');

            if ($oldObj->logo) {
                $this->deleteFile($oldObj->logo);
            }
        }

        try {
            // Handle deleted files
            if (isset($data['deletedFiles']) && !empty($data['deletedFiles'][0])) {
                $deletedFiles = json_decode($data['deletedFiles'][0] ?? '[]', true);
                if (is_array($deletedFiles)) {
                    foreach ($deletedFiles as $fileUrl) {
                        $relativePath = str_replace(asset(''), '', $fileUrl);
                        $media = $oldObj->media()->where('image', $relativePath)->first();
                        if ($media) {
                            $this->deleteFile($media->image);
                            $media->delete();
                        }
                    }
                }
            }
            if (isset($data['deletedFiles'])) {
                unset($data['deletedFiles']);
            }

            // Handle new files
            if (isset($data['fileUpload'])) {
                foreach ($data['fileUpload'] as $file) {
                    $path = $file->store('uploads/sub_service', 'public');
                    $oldObj->media()->create([
                        'image' => 'storage/' . $path,
                    ]);
                }
                unset($data['fileUpload']);
            }

            $oldObj->update($data);
            return response()->json(['status' => 200, 'message' => trns('Data updated successfully.')]);
        } catch (\Exception $e) {
            return response()->json(['status' => 500, 'message' => trns('Something went wrong.'), trns('error') => $e->getMessage()]);
        }
    }
}
