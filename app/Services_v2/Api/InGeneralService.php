<?php

namespace App\Services_v2\Api;

use App\Http\Resources_v2\BaseLodgeResource;
use App\Http\Resources_v2\BaseOrganizationResource;
use App\Http\Resources_v2\BaseRestaurantResource;
use App\Http\Resources_v2\BaseSubServiceResource;
use App\Http\Resources_v2\BaseSuitcaseReservationResource;

use App\Http\Resources_v2\BaseSuitcaseResource;
use App\Http\Resources_v2\BusChairResource;
use App\Http\Resources_v2\CompanyResource;
use App\Http\Resources_v2\MyBaseBusReservationResource;
use App\Http\Resources_v2\MyBaseOrganizationReservationResource;
use App\Http\Resources_v2\MyBaseRestauarantReservationResource;
use App\Http\Resources_v2\MyBaseRoomReservationResource;
use App\Http\Resources_v2\NotificationResourece;
use App\Http\Resources_v2\OtherAppResource;
use App\Http\Resources_v2\PaymentMethodResource;
use App\Http\Resources_v2\PointHistoryResource;
use App\Http\Resources_v2\RestaurantMenuReservationResource;
use App\Http\Resources_v2\RestaurantMenuResource;

use App\Http\Resources_v2\RoomResource;
use App\Http\Resources_v2\SuitcaseReservationDetailResource;
use App\Http\Resources_v2\SuitcaseReservationResource;
use App\Models\BusReservation;
use App\Models\BusReservationDetail;
use App\Models\Company;
use App\Models\Fav;
use App\Models\GeneralSetting;
use App\Models\Lodge;
use App\Models\Notification;
use App\Models\Organization;
use App\Models\OrganizationReservation;
use App\Models\OtherApp;
use App\Models\PointHistory;
use App\Models\Rate;
use App\Models\RateDetail;
use App\Models\Restaurant;
use App\Models\RestaurantReservation;
use App\Models\RoomReservation;
use App\Models\SubService;
use App\Models\SuitcaseReservation;
use App\Models\User as ObjModel;
use App\Services_v2\Admin\CompanyService;
use App\Services_v2\Admin\CouponService;
use App\Services_v2\Admin\LodgeService;
use App\Services_v2\Admin\PaymentMethodService;
use App\Services_v2\Admin\RestaurantMenuService;
use App\Services_v2\Admin\RestaurantReservationService;
use App\Services_v2\Admin\RoomReservationDetailService;
use App\Services_v2\Admin\RoomReservationService;
use App\Services_v2\Admin\SubServiceService;
use App\Services_v2\Admin\WithdrawPointService;
use App\Services_v2\BaseService;
use App\Services_v2\vendor\BusChairService;
use App\Services_v2\vendor\BusReservationService;
use App\Services_v2\vendor\RoomService;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;

class InGeneralService extends BaseService
{

    public function __construct(
        ObjModel $model,
        protected RestaurantService $restaurantService,
        protected RoomReservationDetailService $roomReservationDetailService,
        protected BusReservationService $busReservationService,
        protected BusReservationDetail $busReservationDetail,
        protected RoomService $roomService,
        protected BusChairService $busChairService,
        protected LodgeService $lodgeService,
        protected Fav $fav,
        protected CompanyService $companyService,
        protected Rate $rate,
        protected RateDetail $rateDetail,
        protected RestaurantReservationService $restaurantReservationService,
        protected SubServiceService $subServiceService,
        protected OrganizationReservation $organizationReservation,
        protected RestaurantMenuService $restaurantMenuService,
        protected RoomReservationService $roomReservationService,
        protected Organization $organization,
        protected GeneralSetting $generalSetting,
        protected Notification $notification,
        protected CouponService $couponService,
        private PointHistory $pointHistory,
        protected PaymentMethodService $paymentMethodService,
        protected WithdrawPointService $withdrawPointService,
        protected OtherApp $otherApp,
        protected SuitcaseReservation $suitcaseReservation,

    ) {
        parent::__construct($model);
    }


    public function getMyReservation($data)
    {
        Log::info('[getMyReservation] Function started', ['data' => $data]);

        $user = auth('api')->user();
        Log::info('[getMyReservation] Authenticated user', ['user_id' => $user?->id, 'user_email' => $user?->email]);

        $moduleId = $data['module_id'];
        Log::info('[getMyReservation] Module ID resolved', ['module_id' => $moduleId]);

        if ($moduleId == 1) {
            Log::info('[getMyReservation] Module 1 (Room): Fetching room reservations for user', ['user_id' => $user->id]);

            $reservations = $this->roomReservationService->model
                ->where('user_id', $user->id)
                ->with(['roomReservationDetails', 'payments'])
                ->get();

            Log::info('[getMyReservation] Module 1 (Room): Reservations fetched', ['count' => $reservations->count()]);

            return $this->responseMsg('Reservations retrieved successfully', [
                'reservations' => MyBaseRoomReservationResource::collection($reservations),
            ]);
        } elseif ($moduleId == 2) {
            Log::info('[getMyReservation] Module 2 (Bus): Fetching bus reservations for user', ['user_id' => $user->id]);

            $reservations = $this->busReservationService->model
                ->where('user_id', $user->id)
                ->with(['busReservationDetails', 'payments'])
                ->get();

            Log::info('[getMyReservation] Module 2 (Bus): Reservations fetched', ['count' => $reservations->count()]);

            return $this->responseMsg('Reservations retrieved successfully', [
                'reservations' => MyBaseBusReservationResource::collection($reservations),
            ]);
        } elseif ($moduleId == 3) {
            Log::info('[getMyReservation] Module 3 (Restaurant): Fetching restaurant reservations for user', ['user_id' => $user->id]);

            $reservations = $this->restaurantReservationService
                ->model
                ->where('user_id', $user->id)
                ->with(['restaurantReservationDetauls', 'payments'])
                ->get();

            Log::info('[getMyReservation] Module 3 (Restaurant): Reservations fetched', ['count' => $reservations->count()]);

            return $this->responseMsg('Reservations retrieved successfully', [
                'reservations' => MyBaseRestauarantReservationResource::collection($reservations),
            ]);
        } elseif ($moduleId == 4) {
            Log::info('[getMyReservation] Module 4 (Organization): Fetching organization reservations for user', ['user_id' => $user->id]);

            $reservations = $this->organizationReservation
                ->where('user_id', $user->id)
                ->with(['payments'])
                ->get();

            Log::info('[getMyReservation] Module 4 (Organization): Reservations fetched', ['count' => $reservations->count()]);

            return $this->responseMsg('Reservations retrieved successfully', [
                'reservations' => MyBaseOrganizationReservationResource::collection($reservations),
            ]);
        } elseif ($moduleId == 6) {
            Log::info('[getMyReservation] Module 6 (Suitcase): Fetching suitcase reservations for user', ['user_id' => $user->id]);

            $reservations = $this->suitcaseReservation
                ->where('user_id', $user->id)
                ->get();

            Log::info('[getMyReservation] Module 6 (Suitcase): Reservations fetched', ['count' => $reservations->count()]);

            return $this->responseMsg('Suitcase Reservations retrieved successfully', [
                'reservations' => BaseSuitcaseReservationResource::collection($reservations),
            ]);
        }

        Log::warning('[getMyReservation] No matching module found', ['module_id' => $moduleId]);
    }

    public function getMyReservationDetails($data)
    {
        $moduleId = $data['module_id'];
        $reservationId = $data['reservation_id'];

        if ($moduleId == 1) {
            return $this->getRoomReservationDetails($reservationId);
        } elseif ($moduleId == 2) {
            return $this->getBusReservationDetails($reservationId);
        } elseif ($moduleId == 3) {
            return $this->getRestaurantReservationDetails($reservationId);
        } elseif ($moduleId == 4) {
            return $this->getOrganizationReservationDetails($reservationId);
        } elseif ($moduleId == 6) {
            return $this->getSuitcaseReservationDetails($reservationId);
        }

        return $this->responseMsg('Invalid module ID', null);
    }

    public function getRestaurantReservationDetails($reservationId)
    {
        $reservation = $this->restaurantReservationService->model->find($reservationId);

        $days = ($this->getSettingVat('canCancel') ?? 10);
        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($reservation->date) - strtotime($todayDate)) / (60 * 60 * 24));
        $canCancel = $checkTheDiffBetweenTodayAndFromDay >= $days ? Carbon::parse($reservation->date)
            ->subDays($days)->format('Y-m-d') : null;

        $checkIfRated = $this->rate->where('user_id', auth('api')->user()->id)
            ->where('model_id', $reservation->id)
            ->where('model_type', 'App\Models\Restaurant')
            ->where('ratable_id', $reservation->id)
            ->where('ratable_type', 'App\Models\RestaurantReservation')
            ->where('module_id', 3)->first();


        $data = [


            'id' => $reservation->id,
            'restaurant_id' => (int) $reservation->restaurant_id,
            'canCancel' => $canCancel,
            'client_count' => $reservation->client_count,
            'user_phone' => $reservation->user_phone,
            'user_name' => $reservation->user_name,
            'is_rated' => (bool) $checkIfRated,
            'price_table' => 10,
            'total_price' => $reservation->total_price,
            'total_price_after_vat' => $reservation->total_price_after_vat,
            "rule" => $reservation->restaurant->rule ?? "",
            "meals" => $reservation->restaurantReservationDetauls?->count() > 0
                ? RestaurantMenuReservationResource::collection($reservation->restaurantReservationDetauls)
                : [],
            'vat' => round($reservation->total_price_after_vat - $reservation->total_price, 2),
        ];

        return $this->responseMsg('restaurant reservation details retrieved successfully', $data);
    }

    private function getRoomReservationDetails($reservationId)
    {
        $reservation = $this->roomReservationService->model->find($reservationId);

        if (!$reservation) {
            return $this->responseMsg('Room reservation not found', null);
        }

        $roomReservationDetails = $reservation->roomReservationDetails;

        if ($roomReservationDetails == null || $roomReservationDetails->isEmpty()) {
            return $this->responseMsg('Room reservation details not found', null);
        }
        $roomReservationDetails = $roomReservationDetails->pluck('room_id')->toArray();
        $days = ($this->getSettingVat('canCancel') ?? 10);
        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($reservation->from) - strtotime($todayDate)) / (60 * 60 * 24));
        $canCancel = $reservation->cancelled_at == null && $checkTheDiffBetweenTodayAndFromDay >= $days ? Carbon::parse($reservation->from)->subDays($days)->format('Y-m-d') : null;

        $checkIfRated = $this->rate->where('user_id', auth('api')->user()->id)
            ->where('model_id', $reservation->id)
            ->where('model_type', 'App\Models\Lodge')
            ->where('ratable_id', $reservation->id)
            ->where('ratable_type', 'App\Models\RoomReservation')
            ->where('module_id', 1)->first();
        $lodge = $reservation->roomReservationDetails->first()?->room?->lodge;

        $data = [
            'id' => $reservation->id,
            // 'from' => Carbon::parse($reservation->from)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            // 'to' => Carbon::parse($reservation->to)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'from' => $reservation->from,
            'to' => $reservation->to,
            'canCancel' => $canCancel,
            'is_rated' => (bool) $checkIfRated,
            'lodge_id' => $lodge->id,
            'process' => (int) $reservation->process,
            'guest' => (int) $reservation->guest,
            'rooms' => RoomResource::collection($this->roomService->model->apply()->whereIn('id', $roomReservationDetails)->get()),
            'total_price' => (string) $reservation->total_price,
            'vat' => (string) ($reservation->total_price_after_vat - $reservation->total_price),
            'total_price_after_vat' => (string) $reservation->total_price_after_vat,
        ];

        return $this->responseMsg('Room reservation details retrieved successfully', $data);
    }

    private function getOrganizationReservationDetails($reservationId)
    {
        $reservation = $this->organizationReservation->find($reservationId);

        if (!$reservation) {
            return $this->responseMsg('Organization reservation details not found', null);
        }
        $days = ($this->getSettingVat('canCancel') ?? 10);
        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($reservation->date) - strtotime($todayDate)) / (60 * 60 * 24));
        $canCancel = $reservation->cancelled_at == null && $checkTheDiffBetweenTodayAndFromDay >= $days ?
            Carbon::parse($reservation->date)->subDays($days)->format('Y-m-d') : null;

        $checkIfRated = $this->rate->where('user_id', auth('api')->user()->id)
            ->where('model_id', $reservation->id)
            ->where('model_type', 'App\Models\Organization')
            ->where('ratable_id', $reservation->id)
            ->where('ratable_type', 'App\Models\OrganizationReservation')
            ->where('module_id', 4)->first();

        $vatPercentage = (float) ($this->getSettingVat('vat_module_3') ?? 0);
        $priceWithVat = (float) $reservation->total_price_after_vat;
        $basePrice = $priceWithVat / (1 + $vatPercentage / 100);
        $vatAmount = round($priceWithVat - $basePrice, 2);

        $data = [
            'id' => (int) $reservation->id,
            'organization_id' => (int) $reservation->wayService->organization_id,
            'rule' => $reservation->wayService->organization->rule,
            'canCancel' => $canCancel,
            'client_count' => (int) $reservation->client_count,
            'date' => $reservation->date,
            'user_name' => $reservation->user_name,
            'user_phone' => $reservation->user_phone,
            'is_rated' => (bool) $checkIfRated,
            'vat' => $vatAmount,
            'total_price' => round($basePrice, 2),
            'total_price_after_vat' => $priceWithVat,
        ];

        return $this->responseMsg('organization reservation details retrieved successfully', $data);
    }

    private function getBusReservationDetails($reservationId)
    {
        $reservation = $this->busReservationService->model->find($reservationId);

        $checkIfRated = $this->rate->where('user_id', auth('api')->user()->id)
            ->where('model_id', $reservation->id)
            ->where('model_type', 'App\Models\Company')
            ->where('ratable_id', $reservation->id)
            ->where('ratable_type', 'App\Models\BusReservation')
            ->where('module_id', 2)->first();

        $days = ($this->getSettingVat('canCancel') ?? 10);
        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($reservation->departure_date) - strtotime($todayDate)) / (60 * 60 * 24));
        $canCancel = $reservation->cancelled_at == null && $checkTheDiffBetweenTodayAndFromDay >= $days ? Carbon::parse($reservation->departure_date)->subDays($days)->format('Y-m-d') : null;

        $data = [
            'id' => $reservation->id,

            'from_departure_company_station' => $reservation->form_bus_time->fromCompanySituation->name,
            'to_departure_company_station' => $reservation->form_bus_time->toCompanySituation->name,
            'from_return_company_station' => $reservation->return_bus_time_id ? $reservation->to_bus_time->fromCompanySituation->name : null,
            'to_return_company_station' => $reservation->return_bus_time_id ? $reservation->to_bus_time->toCompanySituation->name : null,
            'departure_date' => $reservation->departure_date,
            'return_date' => $reservation->return_date ?? null,
            'bus' => $reservation->form_bus_time->bus->busModel->name,
            'plate_number' => $reservation->form_bus_time->bus->plate_number,
            'chairs' => (int) $reservation->return_bus_time_id ? $reservation->to_bus_time->bus->busModel->chairs : null,
            'from_departure_time' => Carbon::parse($reservation->form_bus_time->from_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'from_return_time' => $reservation->return_bus_time_id ? Carbon::parse($reservation->to_bus_time->from_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A') : null,
            'from_departure_time_price' => (float) $reservation->form_bus_time->price,
            'from_return_time_price' => $reservation->return_bus_time_id ? (float) $reservation->to_bus_time->price : null,
            'total_price' => (float) $reservation->total_price,
            'vat' => $reservation->total_price_after_vat - $reservation->total_price,
            'total_price_after_vat' => (float) $reservation->total_price_after_vat,
            'rule' => '<p><strong>' . $reservation->form_bus_time->bus->company->rule . '</strong></p>',
            'company_id' => (int) $reservation->form_bus_time->bus->company_id,
            'canCancel' => $canCancel,
            'is_rated' => (bool) $checkIfRated,
            'departure_guests' => (int) $reservation->departure_guests,
            'return_guests' => (int) $reservation->return_guests,
            'departureReservedChairsNumber' => BusChairResource::collection($this->getDepartureReservedChairs($reservation->id, $reservation->departure_bus_time_id)),
            'returnReservedChairsNumber' => $reservation->is_departure == 1 ? BusChairResource::collection($this->getReturnReservedChairs($reservation->id, $reservation->return_bus_time_id)) : null,
        ];

        return $this->responseMsg('Bus reservation details retrieved successfully', $data);
    }

    private function getDepartureReservedChairs($reservationId, $departureBusTimeId)
    {
        $reservedChairIds = $this->busReservationDetail->where('bus_reservation_id', $reservationId)
            ->where('return_bus_time_id', null)
            ->where('departure_bus_time_id', $departureBusTimeId)
            ->pluck('bus_chair_id');
        return $this->busChairService->model->whereIn('id', $reservedChairIds)->get();
    }

    private function getReturnReservedChairs($reservationId, $returnBusTimeId)
    {
        $reservedChairIds = $this->busReservationDetail->where('bus_reservation_id', $reservationId)
            ->where('departure_bus_time_id', null)
            ->where('return_bus_time_id', $returnBusTimeId)
            ->pluck('bus_chair_id');
        return $this->busChairService->model->whereIn('id', $reservedChairIds)->get();
    }

    private function getSuitcaseReservationDetails($reservationId)
    {
        $reservation = $this->suitcaseReservation->find($reservationId);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', [], 404);
        }

        return $this->responseMsg('Suitcase reservation details retrieved successfully', new SuitcaseReservationDetailResource($reservation));
    }

    public function addOrDeleteToFav($data)
    {
        $modelId = $data['id'];
        $moduleId = $data['module_id'];
        $modelType = $this->getModelType($moduleId);

        $isFav = $this->fav->where('user_id', auth('api')->user()->id)
            ->where('module_id', $moduleId)
            ->where('model_type', $modelType)
            ->where('model_id', $modelId)
            ->first();

        if ($isFav) {
            $isFav->delete();
            return $this->responseMsg('removed successfully from favorites');
        }

        $this->fav->create([
            'user_id' => auth()->user()->id,
            'module_id' => $moduleId,
            'model_type' => $modelType,
            'model_id' => $modelId
        ]);

        return $this->responseMsg('added successfully to favorites');
    }

    public function getMyFavs($data)
    {
        $moduleId = $data['module_id'];
        $modelType = $this->getModelType($moduleId);

        $favs = $this->fav->where('user_id', auth('api')->user()->id)
            ->where('module_id', $moduleId)
            ->where('model_type', $modelType)
            ->pluck('model_id');


        if ($moduleId == 1) {
            $lodges = $this->lodgeService->model->whereIn('id', $favs)->get();
            return $this->responseMsg('data found successfully', BaseLodgeResource::collection($lodges));
        } elseif ($moduleId == 2) {
            $companies = $this->companyService->model->whereIn('id', $favs)->get();
            return $this->responseMsg('data found successfully', CompanyResource::collection($companies));
        } elseif ($moduleId == 3) {
            $restaurants = $this->restaurantService->model->whereIn('id', $favs)->get();
            return $this->responseMsg('data found successfully', BaseRestaurantResource::collection($restaurants));
        } elseif ($moduleId == 4) {
            $organization = $this->organization->whereIn('id', $favs)->get();
            return $this->responseMsg('data found successfully', BaseOrganizationResource::collection($organization));
        } elseif ($moduleId == 5) {
            $subServices = $this->subServiceService->model->whereIn('id', $favs)->get();

            return $this->responseMsg('data found successfully', BaseSubServiceResource::collection($subServices));
        }

        return $this->responseMsg('data found successfully', $favs);
    }

    private function getModelType($moduleId)
    {
        return match ($moduleId) {
            '1' => Lodge::class,
            '2' => Company::class,
            '3' => Restaurant::class,
            '4' => Organization::class,
            '5' => SubService::class,
            default => null,
        };
    }


    public function cancelReservation($data)
    {
        $moduleId = $data['module_id'];
        $reservation = $this->getReservationById($moduleId, $data['reservation_id']);
        $daysUntilReservation = $this->getDaysUntilReservation($moduleId, $reservation);

        if ($this->canCancelReservation($reservation, $daysUntilReservation)) {
            $reservation->process = 3;
            $reservation->cancelled_at = Carbon::now();
            $reservation->save();

            return $this->responseMsg('Reservation canceled successfully', true);
        }

        return $this->getCancelReservationErrorMsg($reservation);
    }

    private function getReservationById($moduleId, $reservationId)
    {
        if ($moduleId == 1) {
            return $this->roomReservationService->getById($reservationId);
        } elseif ($moduleId == 2) {
            return $this->busReservationService->getById($reservationId);
        } elseif ($moduleId == 3) {
            return $this->restaurantReservationService->getById($reservationId);
        } elseif ($moduleId == 4) {
            return $this->organizationReservation->find($reservationId);
        } elseif ($moduleId == 6) {
            return $this->suitcaseReservation->find($reservationId);
        }
        return null;
    }

    private function getDaysUntilReservation($moduleId, $reservation)
    {
        $dateField = match ($moduleId) {
            '1' => 'from',
            '2' => 'departure_date',
            '3' => 'date',
            '4' => 'date',
            '6' => 'from',
            default => null
        };


        return Carbon::parse($reservation->$dateField)->diffInDays(Carbon::today());
    }

    private function canCancelReservation($reservation, $daysUntilReservation)
    {
        $days = ($this->getSettingVat('canCancel') ?? 10);
        return $daysUntilReservation >= $days && !in_array($reservation->process, [2, 3]) && $reservation->cancelled_at == null;
    }

    private function getCancelReservationErrorMsg($reservation)
    {
        if ($reservation->process == 2) {
            return $this->responseMsg('You can\'t cancel this reservation because it is already completed', false);
        } elseif ($reservation->process == 3 && $reservation->cancelled_at != null) {
            return $this->responseMsg('You can\'t cancel this reservation because it is already canceled', false);
        } else {
            return $this->responseMsg('You can\'t cancel this reservation because the cancellation period is over', false);
        }
    }

    public function AddRate($data)
    {
        $reservationId = $data['reservation_id'];
        $modelId = $data['id'];
        $moduleId = $data['module_id'];
        $modelType = $this->getModelType($moduleId);
        $rates = $data['rates'];
        $average = array_sum($rates) / count($rates);
        $subModelType = $this->getReservationModel($moduleId);

        // check process status


        if ($this->getReservationModel($moduleId)::find($reservationId)->process !== 2) {
            return $this->responseMsg('You can\'t add rate to this reservation because it is  not completed', false);
        }

        $existingRate = $this->rate->where('user_id', auth()->user()->id)
            ->where('module_id', $moduleId)
            ->where('model_id', $modelId)
            ->where('model_type', $modelType)
            ->where('ratable_id', $reservationId)
            ->where('ratable_type', $subModelType)
            ->first();

        if ($existingRate) {
            return $this->responseMsg('You have already rated this item', null, 402);
        }

        $rate = $this->rate->create([
            'user_id' => auth()->user()->id,
            'module_id' => $moduleId,
            'model_id' => $modelId,
            'model_type' => $modelType,
            'comment' => $data['comment'],
            'average' => floor($average),
            'ratable_id' => $reservationId,
            'ratable_type' => $subModelType
        ]);

        foreach ($rates as $key => $value) {
            $this->rateDetail->create([
                'rate_id' => $rate->id,
                'key' => $key,
                'value' => $value
            ]);
        }

        return $this->responseMsg('Rate added successfully', true);
    }

    public function getReservationModel($moduleId)
    {
        return match ($moduleId) {
            '1' => RoomReservation::class,
            '2' => BusReservation::class,
            '3' => RestaurantReservation::class,
            '4' => OrganizationReservation::class,
            default => null,
        };
    }

    public function getSettings()
    {
        $apps = $this->otherApp->where('status', 1)->get();
        $settings = $this->generalSetting->all();
        if ($settings->count() > 0) {
            return $this->responseMsg('Settings retrieved successfully', [

                'about_us' => $settings->where('key', 'about_us')->first() ? $settings->where('key', 'about_us')->first()->value : null,
                'terms_and_conditions' => $settings->where('key', 'terms_and_conditions')->first() ? $settings->where('key', 'terms_and_conditions')->first()->value : null,
                'privacy' => $settings->where('key', 'privacy')->first() ? $settings->where('key', 'privacy')->first()->value : null,
                'point_value' => $settings->where('key', 'point_value')->first() ? $settings->where('key', 'point_value')->first()->value : null,
                'android_app_version' => $settings->where('key', 'android_app_version')->first() ? $settings->where('key', 'android_app_version')->first()->value : '1.0.0',
                'ios_app_version' => $settings->where('key', 'ios_app_version')->first() ? $settings->where('key', 'ios_app_version')->first()->value : '1.0.0',
                'development_mode' => $settings->where('key', 'development_mode')->first() ? $settings->where('key', 'development_mode')->first()->value : false,
                'app_mentainance' => $settings->where('key', 'app_mentainance')->first() ? $settings->where('key', 'app_mentainance')->first()->value : false,
                'apps' => OtherAppResource::collection($apps),


            ]);
        } else {
            return $this->responseMsg('Settings retrieved successfully', [


                'apps' => OtherAppResource::collection($apps),


            ]);
        }

        return $this->responseMsg('Settings not found', null, 404);
    }

    public function getNotifications()
    {
        $notifications = $this->notification->where('user_id', auth('api')->user()->id)->get();
        if ($notifications->count() > 0) {
            return $this->responseMsg('Notifications retrieved successfully', NotificationResourece::collection($notifications));
        }

        return $this->responseMsg('Notifications not found', null, 404);
    }

    public function seenNotification($request)
    {
        $notification = $this->notification->find($request['notification_id']);
        if ($notification && $notification->seen == 0 && $notification->user_id == auth('api')->user()->id) {
            $notification->seen = 1;
            $notification->save();
            return $this->responseMsg('Notifications seen successfully', null);
        }

        return $this->responseMsg('Notification not found or already seen or not belong to you ', null, 404);
    }

    public function changeLang($request)
    {
        $lang = $request['lang'] ?? null;

        if (!in_array($lang, ['en', 'ar'])) {
            return $this->responseMsg('Language must be either "en" or "ar"', null, 400);
        }

        App::setLocale($lang);


        return $this->responseMsg('Language changed successfully', null);
    }

    public function continueToPayUsingPoints($request)
    {
        $reservationModel = $this->getReservationModel($request['module_id']);
        $reservation = $reservationModel::find($request['reservation_id']);

        // return response()->json([
        //     "mdoel_id" => $reservationModel,
        //     "reservation" => $reservation,
        // ]);

        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        if ($reservation->discount !== null) {
            return $this->responseMsg('Coupon already used for this reservation', null, 400);
        }


        $totalToPay = $reservation->total_price_after_vat;

        if (!empty($request['code'])) {
            $coupon = $this->couponService->model
                ->where('code', $request['code'])
                ->where('from', '<=', Carbon::now()->format('Y-m-d'))
                ->where('to', '>=', Carbon::now()->format('Y-m-d'))
                ->whereColumn('used', '<', 'limit')
                ->where('module_id', $request['module_id'])
                ->first();

            if (!$coupon) {
                return $this->responseMsg('Coupon not found', null, 404);
            }

            $discountRate = $coupon->value / 100;
            $totalToPay *= (1 - $discountRate);

            $reservation->discount = $coupon->value;
            $reservation->save();
        }

        $loyaltyRate = $this->generalSetting->where('key', 'loyalty_points')->first()->value ?? 5;

        $user = auth('api')->user();
        $userPointsValue = $user->points * $loyaltyRate;


        if ($userPointsValue >= $totalToPay) {
            $pointsToDeduct = $totalToPay / $loyaltyRate;

            $user->points -= $pointsToDeduct;
            $user->save();

            $reservation->process = 1;
            $reservation->save();

            // store in points history
            $this->pointHistory->create([
                'user_id' => $user->id,
                'points' => $pointsToDeduct,
                'reference_table' => (new $reservationModel)->getTable(),
            ]);

            return $this->responseMsg('Success', null);
        }

        return $this->responseMsg('Not enough points to complete the payment', null, 400);
    }


    public function getMyPointHistory()
    {


        $objs = $this->pointHistory->where('user_id', auth('api')->user()->id)->orderBy('created_at', 'desc')->get();
        return $this->responseMsg('Success', PointHistoryResource::collection($objs));
    }

    public function getPaymentMethods()
    {
        $objs = $this->paymentMethodService->model->apply()->get();

        return $this->responseMsg('تمت العمليه بنجاح', PaymentMethodResource::collection($objs));
    }

    public function addWhitelistPoints($data)
    {
        $user = auth('api')->user();

        $this->withdrawPointService->model->create([
            'user_id' => $user->id,
            'points' => $data['points'],
            'number' => $data['number'],
            'payment_method_id' => $data['payment_method_id'],
        ]);

        return $this->responseMsg('done successfully', null);
    }
}
