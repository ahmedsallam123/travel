<?php

namespace App\Services_v2\Api;


use App\Http\Resources_v2\BaseLodgeResource;
use App\Http\Resources_v2\BaseRestaurantResource;
use App\Http\Resources_v2\PlaceResource;
use App\Http\Resources_v2\RestaurantGategoryResource;
use App\Http\Resources_v2\RestaurantMenuCategoryResource;
use App\Http\Resources_v2\RestaurantMenuResource;
use App\Http\Resources_v2\RestaurantResource;
use App\Models\GeneralSetting;
use App\Models\ReservationPayment;
use App\Models\Restaurant as ObjModel;
use App\Services_v2\Admin\CouponService;
use App\Services_v2\Admin\RestaurantCategoryService;
use App\Services_v2\Admin\RestaurantHoursService;
use App\Services_v2\Admin\RestaurantMenuCategoryService;
use App\Services_v2\Admin\RestaurantMenuService;
use App\Services_v2\Admin\RestaurantReservationDetailService;
use App\Services_v2\Admin\RestaurantReservationService;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\PlaceService;
use App\Traits\PayMobTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class RestaurantService extends BaseService
{
    use PayMobTrait;

    public function __construct(
        ObjModel $model,
        protected PlaceService $placeService,
        protected RestaurantCategoryService $restaurantCategoryService,
        protected RestaurantMenuCategoryService $restaurantMenuCategoryService,
        protected RestaurantMenuService $restaurantMenuService,
        protected RestaurantReservationService $restaurantReservationService,
        protected RestaurantReservationDetailService $restaurantReservationDetailService,
        protected CouponService $couponService,
        protected RestaurantHoursService $restaurantHoursService,

    ) {
        parent::__construct($model);
    }


    public function getCategoryRestaurants()
    {
        $objs = $this->restaurantCategoryService->model->apply()->get();
        if ($objs->isEmpty()) {
            return $this->responseMsg('no data found', []);
        }

        return $this->responseMsg('success', RestaurantGategoryResource::collection($objs));
    }

    public function getRestaurants($data)
    {
        $objs = $this->model->apply()->when($data->restaurant_category_id, function ($query, $categoryId) {
            return $query->where('restaurant_category_id', $categoryId);
        })->get();
        if ($objs->isEmpty()) {

            return $this->responseMsg('no data found', [], 200);
        }

        return $this->responseMsg('success', BaseRestaurantResource::collection($objs));

    }


    public function getRestaurantDetails($id)
    {
        $obj = $this->model->findOrFail($id);
        if (!$obj) {
            return $this->responseMsg('no data found', [], 200);
        }

        $restaurantHours = $this->restaurantHoursService->model->where('restaurant_id', $id)->get();

        $obj->is_open = $this->checkIfNowIsInRestaurantHours($restaurantHours);

        return $this->responseMsg('success', new RestaurantResource($obj));
    }

    public function checkIfNowIsInRestaurantHours($restaurantHours)
    {
        $now = Carbon::now();
        $todayName = $now->format('l');
        $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        foreach ($restaurantHours as $hour) {
            try {
                $from = Carbon::createFromFormat('H:i:s', $hour->from);
                $to = Carbon::createFromFormat('H:i:s', $hour->to);
            } catch (\Exception $e) {
                continue;
            }

            $fromDay = $hour->fromDay;
            $toDay = $hour->toDay;

            if ($fromDay == $toDay) {

                if ($todayName == $fromDay && $now->between($from, $to)) {
                    return true;
                }
            } else {

                $fromIndex = array_search($fromDay, $daysOfWeek);
                $toIndex = array_search($toDay, $daysOfWeek);
                $todayIndex = array_search($todayName, $daysOfWeek);


                if ($toIndex < $fromIndex) {
                    $toIndex += 7;
                    if ($todayIndex < $fromIndex) {
                        $todayIndex += 7;
                    }
                }

                if ($todayIndex === $fromIndex) {
    
                    if ($now->gte($from)) {
                        return true;
                    }
                } elseif ($todayIndex === $toIndex) {
    
                    if ($now->lte($to)) {
                        return true;
                    }
                } elseif ($todayIndex > $fromIndex && $todayIndex < $toIndex) {
    
                    return true;
                }
            }
        }

        return false;
    }
    public function getMenuCategoryRestaurants($data)
    {
        if (!$data->restaurant_id) {

            return $this->responseMsg('restaurant id is required');
        }
        $objs = $this->restaurantMenuCategoryService->model->apply()->where('restaurant_id', $data->restaurant_id)->get();
        if ($objs->isEmpty()) {

            return $this->responseMsg('no data found', [], 200);
        }

        return $this->responseMsg('success', RestaurantMenuCategoryResource::collection($objs));

    }

    public function getRestaurantMenu($request)
    {
        $objs = $this->restaurantMenuService->model->apply()->when($request->restaurant_menu_category_id, function ($query, $categoryId) {
            return $query
                ->where('restaurant_menu_category_id', $categoryId);
        })->where('restaurant_id', $request->restaurant_id)
            ->get();
        if ($objs->isEmpty()) {

            return $this->responseMsg('no data found', [], 200);
        }

        return $this->responseMsg('success', RestaurantMenuResource::collection($objs));

    }

    public function addRestaurantReservation($data)
    {
        // store in restaurant reservation table
        $restaurant = $this->model->findOrFail($data->restaurant_id);
        $data['user_id'] = auth('api')->id();
        $obj = $this->restaurantReservationService->model->create([
            'user_id' => $data->user_id,
            'user_name' => $data->user_name,
            'user_phone' => $data->user_phone,
            'date' => $data->date,
            'client_count' => $data->client_count,
            'restaurant_id' => $data->restaurant_id,
        ]);

        // check if user reserve a menus
        if ($data->has('restaurant_menu_ids') && $data->has('counts')) {
            $totalPrice = 0;
            $menuPrices = 0;

            for ($i = 0; $i < count($data->restaurant_menu_ids); $i++) {
                $menuId = $data->restaurant_menu_ids[$i] ?? null;
                $count = $data->counts[$i] ?? 1; // default 1 لو مش مبعوت

                if (!$menuId) {
                    continue; // تخطي لو مش موجود
                }

                $this->restaurantReservationDetailService->model->create([
                    'restaurant_menu_id' => $menuId,
                    'count' => $count,
                    'restaurant_reservation_id' => $obj->id,
                ]);

                $menu = $this->restaurantMenuService->model->findOrFail($menuId);
                $menuPrice = $menu->discount == 0 ? $menu->price : $menu->price * (1 - $menu->discount / 100);
                $menuPrices += $menuPrice;

                $totalPrice += $menuPrice * $count;
            }

            $total_price_after_vat = $totalPrice + ($totalPrice * ($restaurant->vat + $this->getSettingVat('vat_module_Restaurant')) / 100);
        } else {
            $totalPrice = $data->client_count * 10;
            $vatPercent = $restaurant->vat + GeneralSetting::where("key", "vat_module_3")->value("value");
            $total_price_after_vat = $totalPrice + ($totalPrice * ($vatPercent / 100));

        }


        $obj->update([
            // add vat of reservation to table  as 10 pounds I have added this a static until we have a vat for each restaurant
            'total_price' => $totalPrice,
            'total_price_after_vat' => $total_price_after_vat,
        ]);

        $response = [
            'reservation_id' => $obj->id,
            'total_price_of_meals' => $menuPrices ?? null,
            'price_table' => 10,
            'total_price_after_vat' => $total_price_after_vat,
            'vat' => (float) round($total_price_after_vat - $totalPrice, 2),
            'total_price' => $totalPrice,
        ];
        return $this->responseMsg('success', $response, 200);
    }

    public function checkCoupon($data)
    {
        $coupon = $this->couponService->model
            ->where('code', $data['code'])
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))
            ->where('to', '>=', Carbon::now()->format('Y-m-d'))
            ->whereColumn('used', '<', 'limit')
            ->where('module_id', $data['module_id'])
            ->first();
        if (!$coupon) {
            return $this->responseMsg('Coupon not found', null, 404);
        }
        $price_after_discount = $data['amount'] * (1 - ($coupon->value / 100));

        return $this->responseMsg('Coupon found', $price_after_discount);

    }


    public function continueToPayRestaurant($data)
    {
        Log::info('[continueToPayRestaurant] Started', [
            'input_data' => $data,
        ]);

        $reservation = $this->restaurantReservationService->model->find($data['reservation_id']);

        if (!$reservation) {
            Log::warning('[continueToPayRestaurant] Reservation not found', [
                'reservation_id' => $data['reservation_id'],
            ]);
            return $this->responseMsg('Reservation not found', null, 404);
        }

        Log::info('[continueToPayRestaurant] Reservation found', [
            'reservation_id' => $reservation->id,
            'total_price_after_vat' => $reservation->total_price_after_vat,
            'current_discount' => $reservation->discount,
        ]);

        if ($reservation->process == 1) {
            Log::warning('[continueToPayRestaurant] Reservation already paid', [
                'reservation_id' => $reservation->id,
            ]);
            return $this->responseMsg('Reservation already paid', null, 400);
        }

        if ($reservation->discount !== null) {
            Log::warning('[continueToPayRestaurant] Coupon already used for this reservation', [
                'reservation_id' => $reservation->id,
                'discount' => $reservation->discount,
            ]);
            return $this->responseMsg('Coupon already used for this reservation', null, 400);
        }

        $needToPay = $reservation->total_price_after_vat;
        Log::info('[continueToPayRestaurant] Initial amount to pay', [
            'need_to_pay' => $needToPay,
        ]);

        if (isset($data['code'])) {
            Log::info('[continueToPayRestaurant] Coupon code provided, searching for coupon', [
                'code' => $data['code'],
                'module_id' => $data['module_id'] ?? null,
                'date_now' => Carbon::now()->format('Y-m-d'),
            ]);

            $coupon = $this->couponService->model
                ->where('code', $data['code'])
                ->where('from', '<=', Carbon::now()->format('Y-m-d'))
                ->where('to', '>=', Carbon::now()->format('Y-m-d'))
                ->whereColumn('used', '<', 'limit')
                ->where('module_id', $data['module_id'])
                ->first();

            if (!$coupon) {
                Log::warning('[continueToPayRestaurant] Coupon not found or expired/limit reached', [
                    'code' => $data['code'],
                    'module_id' => $data['module_id'] ?? null,
                ]);
                return $this->responseMsg('Coupon not found', null, 404);
            }

            Log::info('[continueToPayRestaurant] Coupon found and valid', [
                'coupon_id' => $coupon->id,
                'coupon_code' => $coupon->code,
                'coupon_value' => $coupon->value,
                'used' => $coupon->used,
                'limit' => $coupon->limit,
            ]);

            $needToPay *= (1 - ($coupon->value / 100));

            Log::info('[continueToPayRestaurant] Amount after coupon discount applied', [
                'need_to_pay_after_discount' => $needToPay,
                'discount_percentage' => $coupon->value,
            ]);
        } else {
            Log::info('[continueToPayRestaurant] No coupon code provided, using full price');
        }

        Log::info('[continueToPayRestaurant] Generating payment URL', [
            'need_to_pay' => $needToPay,
            'reservation_id' => $reservation->id,
            'model_type' => 'App\Models\RestaurantReservation',
            'module' => 'restaurant',
        ]);

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\RestaurantReservation', 'restaurant');

        Log::info('[continueToPayRestaurant] Payment URL generated successfully', [
            'result' => $result,
        ]);

        return $this->responseMsg('success', $result);
    }

    public function checkPaymentRestaurant($data)
    {
        Log::info('[checkPaymentRestaurant] Started', [
            'input_data' => $data,
        ]);

        $reservation = $this->restaurantReservationService->model->find($data['reservation_id']);

        if (!$reservation) {
            Log::warning('[checkPaymentRestaurant] Reservation not found', [
                'reservation_id' => $data['reservation_id'],
            ]);
            return $this->responseMsg('Reservation not found', null, 404);
        }

        Log::info('[checkPaymentRestaurant] Reservation found', [
            'reservation_id' => $reservation->id,
            'process' => $reservation->process,
            'discount' => $reservation->discount,
        ]);

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\RestaurantReservation')
            ->latest('id')
            ->first();

        if (!$payment) {
            Log::warning('[checkPaymentRestaurant] Payment record not found', [
                'reservation_id' => $reservation->id,
                'reservationable_type' => 'App\Models\RestaurantReservation',
            ]);
            return $this->responseMsg('Payment not found', null, 404);
        }

        Log::info('[checkPaymentRestaurant] Payment record found', [
            'payment_id' => $payment->id,
            'reference_id' => $payment->reference_id,
            'transaction_id' => $payment->transaction_id,
        ]);

        Log::info('[checkPaymentRestaurant] Checking payment status via gateway', [
            'reference_id' => $payment->reference_id,
        ]);

        $process = $this->checkPaymentStatus($payment->reference_id);
        $payment->refresh();

        // Fallback: if transaction_id is still null, try to recover from stored payment_response
        $transactionId = $payment->transaction_id;
        if (!$transactionId && $payment->payment_response) {
            $storedResponse = is_array($payment->payment_response)
                ? $payment->payment_response
                : json_decode($payment->payment_response, true);
            $transactionId = $storedResponse['id'] ?? $storedResponse['transaction_id'] ?? null;

            if ($transactionId) {
                $payment->transaction_id = $transactionId;
                $payment->save();
                Log::info('[checkPaymentRestaurant] transaction_id recovered from payment_response', [
                    'transaction_id' => $transactionId,
                ]);
            }
        }

        Log::info('[checkPaymentRestaurant] Payment status result', [
            'process' => $process,
            'transaction_id' => $transactionId,
        ]);

        if ($process) {
            Log::info('[checkPaymentRestaurant] Payment successful, applying coupon if any', [
                'code' => $data['code'] ?? null,
            ]);

            $coupon = $this->applyCoupon($data);

            if ($coupon) {
                Log::info('[checkPaymentRestaurant] Coupon applied to reservation', [
                    'coupon_id' => $coupon->id,
                    'coupon_value' => $coupon->value,
                    'reservation_id' => $reservation->id,
                ]);
                $reservation->discount = $coupon->value;
            } else {
                Log::info('[checkPaymentRestaurant] No coupon applied');
            }

            $reservation->process = 1;
            $reservation->save();

            Log::info('[checkPaymentRestaurant] Reservation updated as processed', [
                'reservation_id' => $reservation->id,
                'process' => $reservation->process,
                'discount' => $reservation->discount,
            ]);

            return $this->responseMsg('success', [
                'status' => true,
                'transaction_id' => $transactionId, // never null on success
            ]);
        }

        Log::warning('[checkPaymentRestaurant] Payment failed or not confirmed', [
            'reservation_id' => $reservation->id,
            'process_result' => $process,
            'transaction_id' => $transactionId,
        ]);

        // On failure: omit transaction_id entirely so mobile never sees null
        return $this->responseMsg('failed', ['status' => false]);
    }
    private function applyCoupon($data)
    {
        if (!isset($data['code'])) {
            return null;
        }

        $coupon = $this->couponService->model
            ->where('code', $data['code'])
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))->where('to', '>=', Carbon::now()->format('Y-m-d'))
            ->whereColumn('used', '<', 'limit')
            ->where('module_id', $data['module_id'])
            ->first();

        if ($coupon) {
            $coupon->used += 1;
            $coupon->save();
        }

        return $coupon;
    }


}
