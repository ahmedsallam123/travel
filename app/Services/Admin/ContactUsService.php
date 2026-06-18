<?php

namespace App\Services\Admin;

use App\Models\ContactUs as ObjModel;
use App\Services\BaseService;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Str;
use function Termwind\renderUsing;


class ContactUsService extends BaseService
{
    
    protected string $folder = 'admin/contact_us';
    protected string $route = 'contactUs';


    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }


    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn("type", function ($obj) {
                    if ($obj->type == "0") {
                        return '
                               <!-- Approved Button -->
                                <button class="btn btn-pill btn-success-light approve-btn" data-id="' . $obj->id . '">
                                    <i class="fas fa-check-circle text-success"></i>
                                </button>

                                <!-- Refused Button -->
                                <button class="btn btn-pill btn-danger-light refuse-btn" data-id="' . $obj->id . '">
                                    <i class="fas fa-times-circle text-danger"></i>
                                </button>
                        ';
                    } elseif ($obj->type == "1") {
                        return "<h5 class='text-success'>approved</h5>";
                    } else {
                        return "<h5 class='text-danger'>refused</h5>";
                    }
                })
                ->editcolumn('module_id', function ($obj) {
                    return $obj->module->name;
                })->editcolumn('message', function ($obj) {
                    return '<span title="' . $obj->message . '">' . Str::limit($obj->message, 50, '...') . '</span>';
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
        ]);
    }


    public function store($data): \Illuminate\Http\JsonResponse
    {

        try {
            $this->createData($data);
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
        $oldObj = $this->getById($id);

        if (isset($data['image'])) {
            $data['image'] = $this->handleFile($data['image'], 'ContactUs');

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




    public function approvedContact(Request $request)
    {
        return $this->updateContactStatus($request, '1', 'approved');
    }


    // For Refused
    public function refusedContact(Request $request)
    {
        return $this->updateContactStatus($request, '2', 'refused');
    }

    
    private function updateContactStatus($request, $status, $action)
    {
        try {
            $item = $this->model->find($request->input('id'));

            if (!$item) {
                return response()->json([
                    'status' => 404,
                    'message' => trns('item_not_found')
                ], 404);
            }

            $item->type = $status;
            $item->save();

            return response()->json([
                'status' => 200,
                'message' => trns($action . '_successfully')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
