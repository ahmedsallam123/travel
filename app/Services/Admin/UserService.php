<?php

namespace App\Services\Admin;

use App\Models\User as ObjModel;
use Yajra\DataTables\DataTables;
use App\Services\BaseService;
use Illuminate\Support\Facades\Auth;

class UserService extends BaseService
{
    protected string $folder = 'admin/user';
    protected string $route = 'users';

    public function __construct(ObjModel $model)
    {
        parent::__construct($model);
    }

    public function index($request)
    {
        if ($request->ajax()) {
            $query = $this->model->query();

            if ($request->has('statusSelection') && $request->statusSelection !== '' && $request->statusSelection !== 'show_all') {
                $status = ($request->statusSelection === 'active') ? 1 : 0;
                $query->where('status', $status);
            }

            return DataTables::of($query)
                ->addColumn('action', function ($obj) {
                    $user = Auth::guard('admin')->user();
                    $buttons = '';

                    if ($user && $user->can("update_user")) {
                        $buttons .= '
                            <button type="button" data-id="' . $obj->id . '" class="btn btn-pill btn-info-light editBtn">
                                <i class="fa fa-eye"></i>
                            </button>';
                    }

                    return $buttons;
                })->editcolumn('image', function ($obj) {
                    if ($obj->image == null) {
                        $photo = getFileWithName($obj->name);
                        return '<a href="#" data-bs-toggle="dropdown" class="nav-link pl-2 pr-2 mt-2  leading-none d-flex">
                            <span>
                                <img src="' . $photo . '" alt="profile-user"
                                     class="avatar  ml-xl-3 profile-user brround cover-image">
                            </span>
                            <div class="text-center mt-1 d-none d-xl-block">
                            </div>
                        </a>';
                    }
                    return $this->imageDataTable($obj->image);
                })->editColumn('phone', function ($obj) {
                    return $obj->phone ?? '-';
                })
                ->editColumn('status', function ($obj) {
                    return '
                    <div class="form-check form-switch">
                       <input style="margin-left: 0px;" class="tgl tgl-ios statusBtn form-check-input" data-id="' . $obj->id . '" name="statusBtn" id="statusUser-' . $obj->id . '" type="checkbox" ' . ($obj->status == 1 ? 'checked' : '') . '/>
                       <label class="tgl-btn" dir="ltr" for="statusUser-' . $obj->id . '"></label>
                    </div>';
                })->editColumn('email', function ($obj) {
                    return $obj->email ?? trns('N/A');
                })->editColumn('points', function ($obj) {
                    return $obj->points ?? 0;
                })
                ->addIndexColumn()
                ->escapeColumns([])
                ->make(true);
        } else {
            return view($this->folder . '/index', [
                'route' => $this->route,
                'title' => trns('users')
            ]);
        }
    }


    public function edit($model, $di)
    {
        $roomReservationCount = $model->RoomReservationCount ?? 0;
        $busReservationCount = $model->BusReservationCount ?? 0;
        $organizationReservationCount = $model->OrganizationReservationCount ?? 0;
        $resturantReservationCount = $model->ResturantReservationCount ?? 0;
        return view($this->folder . '/parts/reservations', compact('roomReservationCount', "busReservationCount", "organizationReservationCount", "resturantReservationCount"));
    }


}
