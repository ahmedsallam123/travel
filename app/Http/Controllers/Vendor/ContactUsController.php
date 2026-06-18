<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Services\vendor\ContactUsService;
use Illuminate\Http\Request;
use App\Models\ContactUs as ObjModel;

class ContactUsController extends Controller
{

    public function __construct(protected  ObjModel $objModel , protected ContactUsService $objService)
    {

    }

    public function index(Request $request)
    {
        return $this->objService->index($request);
    }

    public function accept(Request $request)
    {
        $id = $request->input('id');
        return $this->objService->accept($id);
    }
    
    public function refuse(Request $request)
    {
        $id = $request->input('id');
        return $this->objService->refuse($id);
    }
}
