<?php

namespace App\Services_v2\Admin;
use App\Models\Module as ObjModel;
use App\Services_v2\BaseService;
use Yajra\DataTables\DataTables;

class ModuleService extends BaseService
{
    protected string $folder = 'admin/module';
    protected string $route = 'modules';

    public function __construct(ObjModel $objModel)
    {
        parent::__construct($objModel);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $obj = $this->getDataTable();
            return DataTables::of($obj)
                ->editColumn('name', function ($obj) {
                    return $obj->getTranslation('name', app()->getLocale());
                })->editColumn('image', function ($obj) {
                    return $this->imageDataTable($obj->image);})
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


}
