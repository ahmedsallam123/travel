<?php

namespace App\Services\Admin;

use App\Models\Admin as ObjModel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\Auth;

class AdminService extends BaseService
{
    protected string $folder = 'admin/admin';
    protected string $route = 'admins';

    public function __construct(ObjModel $model, protected Role $role)
    {
        parent::__construct($model);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $admins = $this->getDataTable();
            return DataTables::of($admins)
                ->addColumn('action', function ($admins) {
                    $buttons = '';
                    if (Auth::user("admin")->can("update_admin")) {
                        if ($admins->id != 1 || auth()->guard('admin')->user()->id == 1) {
                            $buttons .= '
                                <button type="button" data-id="' . $admins->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-edit"></i>
                                </button>
                        ';
                        }
                    }
                    if (Auth::user("admin")->can("delete_admin")) {
                        if (auth()->guard('admin')->user()->id != $admins->id && $admins->id != 1) {
                            $buttons .= '<button class="btn btn-pill btn-danger-light" data-bs-toggle="modal"
                            data-bs-target="#delete_modal" data-id="' . $admins->id . '" data-title="' . $admins->name . '">
                            <i class="fas fa-trash"></i>
                            </button>';
                        }
                    }

                    return $buttons;
                })

                ->addColumn('role', function ($admins) {
                    return $admins->roles->first()->name;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [

                'route' => $this->route,
                'title' => trns('admins')
            ]);
        }
    }


    public function myProfile()
    {
        $admin = auth()->guard('admin')->user();
        return view($this->folder . '/profile', compact('admin'));
    }


    public function create()
    {
        $roles = $this->role->select('id', 'name')->get();
        return view($this->folder . '/parts/create', compact('roles'));
    }

    public function store($data): \Illuminate\Http\JsonResponse
    {


        $data['code'] = $this->generateCode();
        $data['password'] = Hash::make($data['password']);
        $data['user_name'] = $this->generateUsername($data['name']);
        $roleId = $data['role_id'];
        unset($data['role_id']);
        $model = $this->createData($data);
        if ($model) {
            $role = $this->role->find($roleId);
            if ($role) {
                $model->assignRole($role->name);
                return response()->json(['status' => 200]);
            } else {
                return response()->json(['status' => 405, 'message' => 'Role not found']);
            }
        } else {
            return response()->json(['status' => 405]);
        }
    }

    public function edit($admin)
    {
        $roles = $this->role->select('id', 'name')->get();
        return view($this->folder . '/parts/edit', compact('admin', 'roles'));
    }



    public function editProfile()
    {

        $admin = auth()->guard("admin")->id();
        $admin = $this->model->find($admin);
        return view($this->folder . '/parts/editProfile', compact('admin'));
    }


    public function updateProfile($data)
    {
        try {

            if ($data['password'] && $data['password'] != null) {

                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            if ($this->updateData($id, $data)) {
                return response()->json(['status' => 200, "message" => trns("Data updated successfully."), "reloadPage" => 1]);
            } else {
                return response()->json(['status' => 405, "message" => trns("updated field")]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => 405, "message" => trns("updated field")]);
        }
    }


    public function update($id, $data)
    {

        try {


            if ($data['password'] && $data['password'] != null) {

                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            $roleId = $data['role_id'];
            unset($data['role_id']);

            if ($this->updateData($id, $data)) {
                $admin = $this->getById($id);
                $role = $this->role->find($roleId);
                if ($admin) {
                    $admin->syncRoles($role);
                }
                return response()->json(['status' => 200, "message" => trns("Data updated successfully.")]);
            } else {
                return response()->json(['status' => 405, "message" => trns("updated field")]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => 405, "message" => trns("updated field") . $e->getMessage()]);
        }
    }

    
    protected function generateCode(): string
    {
        do {
            $code = Str::random(11);
        } while ($this->firstWhere(['code' => $code]));

        return $code;
    }
}
