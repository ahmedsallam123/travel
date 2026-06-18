<?php

namespace App\Services_v2\Api;


use App\Http\Resources_v2\BaseOrganizationResource;
use App\Http\Resources_v2\GetWayCategoryResource;
use App\Http\Resources_v2\GetWayServiceCategoryResource;
use App\Http\Resources_v2\OrganizationResource;
use App\Http\Resources_v2\WayResource;
use App\Http\Resources_v2\WayServiceResource;
use App\Models\Company as ObjModel;
use App\Models\GeneralSetting;
use App\Models\OrganizationReservation;
use App\Models\ReservationPayment;
use App\Models\Way;
use App\Services_v2\Admin\CompanyService;
use App\Services_v2\Admin\CouponService;
use App\Services_v2\Admin\OrganizationService;
use App\Services_v2\Admin\WayService;
use App\Services_v2\Admin\WayServiceService;
use App\Services_v2\BaseService;
use App\Traits\NearestDistance;
use App\Traits\PayMobTrait;
use Carbon\Carbon;
use App\Models\WayService as WayServiceModel;
use App\Models\WayServiceCategory as WayServiceCategoryModel;
use Exception;

class EntertainmentService extends BaseService
{
    use PayMobTrait, NearestDistance;

    public function __construct(ObjModel                          $model,
                                protected \App\Services\Admin\WayServiceService $wayService,
                                protected WayServiceService $wayServiceService,
                                protected OrganizationService $organizationService,
                                protected  CouponService $couponService,
                                protected OrganizationReservation $organizationReservation,
                                 protected WayServiceCategoryModel $WayServiceCategoryModel,
                                 protected WayServiceModel $WayServiceModel,
                                 protected Way $wayModel


    )
    {
        parent::__construct($model);
    }

    public function getWays()
    {
        $objs=$this->wayModel->where("status" , 1)->get();

        return $this->responseMsg('تمت العمليه بنجاح',WayResource::collection($objs));

    }

    public function getOrganizations($request)
    {
        $objs=$this->organizationService->model->apply()->where('way_id',$request->way_id)->get();

        return $this->responseMsg('تمت العمليه بنجاح',BaseOrganizationResource::collection($objs));

    }

    public function getOrganizationDetails($id)
    {
        $obj=$this->organizationService->model->apply()->find($id);
        if (!$obj){
            return $this->responseMsg('هذا العنصر غير موجود');
        }



        return $this->responseMsg('تمت العمليه بنجاح',new OrganizationResource($obj));

    }

    public function addEntertainmentReservation($data)
    {    
        $wayService = $this->wayServiceService->model->findOrFail($data->way_service_id);
        $organization = $this->organizationService->model->findOrFail($wayService->organization_id);
        $data['user_id'] = auth('api')->id();

        $basePrice = (float)$wayService->price * $data->client_count;

        $setting = GeneralSetting::where('key', 'canCancel')->first();
        $days = $setting ? $setting->value : 10;

        $fromDay = $data['fromDay'] ?? null;
        $toDay = $data['toDay'] ?? null;
        $diff = 1;
        if ($fromDay && $toDay) {
            $diff = max(1, (strtotime($toDay) - strtotime($fromDay)) / (60 * 60 * 24));
        }

        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(
            1,
            (strtotime($fromDay) - strtotime($todayDate)) / (60 * 60 * 24)
        );

        $canCancel = $checkTheDiffBetweenTodayAndFromDay >= $days
            ? Carbon::parse($fromDay)->subDays($days)->format('Y-m-d')
            : null;

        $vatPercentage = (float)(GeneralSetting::where("key", "vat_module_3")->value('value') ?? 0);
        $vatAmount = ($basePrice * $vatPercentage) / 100;
        $priceWithVat = $basePrice + $vatAmount;

        $is_offered = $wayService->organization->is_offered($this);
        $offerDiscount = (float)$wayService->organization->getOfferData("discount");

        $finalPriceAfterDiscount = $offerDiscount > 0
            ? $priceWithVat - ($priceWithVat * $offerDiscount / 100)
            : $priceWithVat;

        $obj = $this->organizationReservation->create([
            'user_id' => $data->user_id,
            'user_name' => $data->user_name,
            'user_phone' => $data->user_phone,
            'date' => $data->date,
            'total_price' => $finalPriceAfterDiscount * $diff,   
            'total_price_after_vat' => $priceWithVat * $diff,    
            'client_count' => $data->client_count,
            'way_service_id' => $data->way_service_id,
        ]);

        $response = [
            'reservation_id' => $obj->id,
            // 'total_price' => $obj->total_price,
            'total_price_after_vat' => $obj->total_price_after_vat,
            'vat' => $obj->total_price_after_vat - $basePrice,

            'is_offered' => $is_offered,
            'offer_discount' =>  (int) $offerDiscount,

            'price_before_discount' => $basePrice,             
            'vat_percentage' => $vatPercentage,                
            'vat_value' => $vatAmount,                         
            'price_with_vat' => $priceWithVat,                 
            'price_after_discount' => $finalPriceAfterDiscount,

            'total_price' => ($finalPriceAfterDiscount * $diff) - $vatAmount, 
            'price' => $finalPriceAfterDiscount / $data->client_count,               
            'total_price_with_vat' => $priceWithVat * $diff,   

            'canCancel' => $canCancel,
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

    public function continueToPayEntertainment($data)
    {
        $reservation = $this->organizationReservation->find($data['reservation_id']);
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

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\OrganizationReservation', 'entertainment');

        return $this->responseMsg('success', $result);
    }


    public function checkPaymentEntertainment($data)
    {
        $reservation = $this->organizationReservation->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\OrganizationReservation')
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
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))
            ->where('to', '>=', Carbon::now()->format('Y-m-d'))
            ->whereColumn('used', '<', 'limit')
            ->where('module_id', $data['module_id'])
            ->first();

        if ($coupon) {
            $coupon->used += 1;
            $coupon->save();
        }

        return $coupon;
    }






    public function getWayServiceCategory()
    {
        try{
            $WayCategories = $this->WayServiceCategoryModel->apply()->get();
            return $this->responseMsg("success", GetWayServiceCategoryResource::collection($WayCategories), 200);
        }catch(Exception $e){
            return $this->responseMsg("field" , $e->getMessage() , 404);
        }
    }



        public function getWayService( $request)
        {
            $categoryId = $request->query('way_service_category_id');
            $organizationId = $request->query('organization_id');

            try {
                $wayService = $this->WayServiceModel
                    ->where("way_service_category_id" ,$categoryId )
                    ->where("organization_id" ,$organizationId )
                    ->get();

                return $this->responseMsg(
                    "success",
                     WayServiceResource::collection($wayService),
                    200
                );
            } catch (\Exception $e) {
                return $this->responseMsg("failed", $e->getMessage(), 404);
            }
        }

}
