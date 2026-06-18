<?php

namespace App\Services_v2\vendor;

use App\Models\Media;
use App\Models\ContactUs as ObjModel;
use App\Services_v2\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;

class ContactUsService extends BaseService
{
    protected string $folder = 'vendor/contactUs';
    protected string $route = 'VendorContactUs';

    public function __construct(protected ObjModel $objModel)
    {
        parent::__construct($objModel);
    }


    public function index($request)
    {
        if ($request->ajax()) {



            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn('subject', function ($obj) {
                    return $obj->subject;
                })->editColumn('user_id', function ($obj) {
                    return $obj->user_id;
                })->addColumn('module', function ($obj) {
                    return $obj->module->name;
                })->addColumn('message', function ($obj) {
                    return $obj->message;
                })->addColumn('action', function ($obj) {
                    if ($obj->type == 0) {
                        $buttons = '
                        <button data-id="'.$obj->id.'" class="btn btn-pill btn-success accept-btn">
                            Accept
                        </button>
                        <button data-id="'.$obj->id.'" class="btn btn-pill btn-danger refuse-btn">
                            Refuse
                        </button>
                    ';
                    }else{
                        $buttons =  match ($obj->type) {
                            "1" => "<p class='text-success'>accepted</p>",
                            "2" => "<p class='text-danger'>refused</p>",
                        };
                    }
                    return $buttons;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder  . '/index', [
                'bladeName' => trns($this->route),
                'route' => $this->route,
            ]);
        }
    }

    public function accept($id)
    {
        try{

             $this->objModel->find($id)->update(['type' => '1']);
            return response()->json([
               "message" => "Accepted",
                'status'=>200
            ]);
        }catch (\Exception $exception){
            return response()->json([
                'message' => $exception->getMessage(),
                'status'=>500
            ]);
        }
    }
    public function refuse($id)
    {
        try{

            $this->objModel->find($id)->update(['type' => '2']);
            return response()->json([
                "message" => "Accepted",
                'status'=>200
            ]);
        }catch (\Exception $exception){
            return response()->json([
                'message' => $exception->getMessage(),
                'status'=>500
            ]);
        }
    }

}
