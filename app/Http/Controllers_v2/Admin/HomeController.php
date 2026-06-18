<?php

namespace App\Http\Controllers_v2\Admin;

use App\Http\Controllers_v2\Controller;
use App\Models\User;
use App\Services_v2\Admin\OrganizationReservationService;
use App\Services_v2\Admin\RestaurantReservationService;
use App\Services_v2\Admin\RoomReservationService;
use App\Services_v2\vendor\BusReservationService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\File;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        protected User $user,
        protected RoomReservationService $roomReservationService,
        protected RestaurantReservationService $reservationService,
        protected BusReservationService  $busReservationService,
        protected OrganizationReservationService $organizationReservationService
    ) {}
    public function index()
    {

        return view('admin/index', [
            "RoomReservation" => $this->roomReservationService->model->where('process', 3)->count(),
            "RestaurantReservation" => $this->reservationService->model->where('process', 3)->count(),
            "BusReservation" => $this->busReservationService->model->where('process', 3)->count(),
            "OrganizationReservation" => $this->organizationReservationService->model->where('process', 3)->count(),
        ]);
    }

    public function clearCache(): JsonResponse
    {
        $logPath = storage_path('logs/laravel.log');

        if (File::exists($logPath)) {
            File::put($logPath, ''); // يمسح المحتوى فقط
            return response()->json(['status' => 200, 'message' => 'Log file cleared successfully.']);
        }
        Artisan::call('optimize:clear');
        return response()->json([
            'status' => 200,
        ]);
    }
}
