<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Admin\OrganizationReservationService;
use App\Services\Admin\RestaurantReservationService;
use App\Services\Admin\RoomReservationService;
use App\Services\vendor\BusReservationService;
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
