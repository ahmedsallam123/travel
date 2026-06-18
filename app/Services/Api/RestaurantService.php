<?php

namespace App\Services\Api;


use App\Http\Resources\BaseLodgeResource;

use App\Http\Resources\BaseRestaurantResource;
use App\Http\Resources\PlaceResource;

use App\Http\Resources\RestaurantGategoryResource;
use App\Http\Resources\RestaurantMenuCategoryResource;
use App\Http\Resources\RestaurantMenuResource;
use App\Http\Resources\RestaurantResource;
use App\Models\GeneralSetting;
use App\Models\ReservationPayment;
use App\Models\Restaurant as ObjModel;
use App\Services\Admin\CouponService;
use App\Services\Admin\RestaurantCategoryService;
use App\Services\Admin\RestaurantHoursService;
use App\Services\Admin\RestaurantMenuCategoryService;
use App\Services\Admin\RestaurantMenuService;
use App\Services\Admin\RestaurantReservationDetailService;
use App\Services\Admin\RestaurantReservationService;
use App\Services\BaseService;

use App\Services\Admin\PlaceService;

use App\Traits\PayMobTrait;
use Carbon\Carbon;

class RestaurantService extends BaseService
{
    use PayMobTrait;

    public function __construct(ObjModel                                $model,
                                protected PlaceService                  $placeService,
                                protected RestaurantCategoryService     $restaurantCategoryService,
                                protected RestaurantMenuCategoryService $restaurantMenuCategoryService,
                                protected RestaurantMenuService         $restaurantMenuService,
                                protected RestaurantReservationService $restaurantReservationService,
                                protected RestaurantReservationDetailService $restaurantReservationDetailService,
                                protected CouponService $couponService,
                                protected RestaurantHoursService $restaurantHoursService,

    )
    {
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

        foreach ($restaurantHours as $hour) {
            try {
                $from = Carbon::createFromFormat('H:i:s', $hour->from);
                $to = Carbon::createFromFormat('H:i:s', $hour->to);
            } catch (\Exception $e) {
                continue;
            }
            if ($now->between($from, $to) &&date('l', strtotime($now)) == $hour->fromDay) {
                return true;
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
                $count  = $data->counts[$i] ?? 1; // default 1 لو مش مبعوت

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
        }
        else {
            $totalPrice = $data->client_count*10;
            $vatPercent = $restaurant->vat + GeneralSetting::where("key", "vat_module_3")->value("value");
            $total_price_after_vat = $totalPrice + ($totalPrice * ($vatPercent / 100));

        }


        $obj->update([
            // add vat of reservation to table  as 10 pounds I have added this a static until we have a vat for each restaurant
            'total_price'=>$totalPrice,
            'total_price_after_vat'=>$total_price_after_vat,
        ]);

        $response=[
            'reservation_id'=>$obj->id,
            'total_price_of_meals'=>$menuPrices?? null,
            'price_table'=>10,
            'total_price_after_vat'=>$total_price_after_vat,
            'vat' => (float)round($total_price_after_vat - $totalPrice, 2),
            'total_price'=>$totalPrice,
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
        $reservation = $this->restaurantReservationService->model->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }
        if ($reservation->discount !== null) {
            return $this->responseMsg('Coupon already used for this reservation', null, 400);
        }
        $needToPay = $reservation->total_price_after_vat;

        if (isset($data['code'])) {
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

            $needToPay *= (1 - ($coupon->value / 100));
        }

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\RestaurantReservation', 'restaurant');

        return $this->responseMsg('success', $result);
    }

    public function checkPaymentRestaurant($data)
    {
        $reservation = $this->restaurantReservationService->model->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\RestaurantReservation')
            ->first();
        if (!$payment) {
            return $this->responseMsg('Payment not found', null, 404);
        }

        $process = $this->checkPaymentStatus($payment->reference_id);
        $payment->refresh();
        $responseData = [
            'status' => $process,
            'transaction_id' => $payment->transaction_id,
        ];

        if ($process) {
            $coupon = $this->applyCoupon($data);
            if ($coupon) {
                $reservation->discount = $coupon->value;
            }
            $reservation->process = 1;
            $reservation->save();

            return $this->responseMsg('success', $responseData);
        }

        return $this->responseMsg('failed', $responseData);
    }
    private function applyCoupon($data)
    {
        if (!isset($data['code'])) {
            return null;
        }

        $coupon = $this->couponService->model
            ->where('code', $data['code'])
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))            ->where('to', '>=', Carbon::now()->format('Y-m-d'))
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
