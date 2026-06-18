<?php

namespace App\Services_v2\Api;

use App\Models\Coupon;
use App\Models\ReservationPayment;
use App\Models\Suitcase as ObjModel;
use App\Models\SuitcaseReservation;
use App\Models\SuitcasteTripDate;
use App\Services_v2\BaseService;
use App\Traits\PayMobTrait;
use Carbon\Carbon;

class SuitcaseService extends BaseService
{
    use PayMobTrait;

    public function __construct(
        ObjModel                               $model,
        protected SuitcaseReservation $suitcaseReservation,
        protected SuitcasteTripDate $suitcasteTripDate,
        protected Coupon $coupon


    ) {
        parent::__construct($model);
    }


    public function addSuitcaseReservation($request)
    {

        $vat = $this->getSettingVat('vat_suitcase');

        $tripDate = $this->suitcasteTripDate->find($request['suitcase_trip_date_id']);
        $tripDate->used += $request['guests'];
        $tripDate->save();
        $totalPriceAfterDiscount = $tripDate->suitcase->discount ? $tripDate->suitcase->price * (1 - $tripDate->suitcase->discount / 100) : $tripDate->suitcase->price;
        $totalPriceAfterAddVat = $totalPriceAfterDiscount * (1 + ($vat / 100));
        $request['user_id'] = auth('api')->id();
        $request['discount'] = $tripDate->discount ?? null;
        $request['total_price'] = $totalPriceAfterDiscount * $request['guests'];
        $request['total_price_after_vat'] = $totalPriceAfterAddVat * $request['guests'];


        $reservation = $this->suitcaseReservation->create($request);
        if (!$reservation) {
            return $this->responseMsg('حدث خطأ أثناء الحجز', [], 500);
        }

        return $this->responseMsg('success', new \App\Http\Resources\SuitcaseReservationResource($reservation), 200);
    }

    public function checkCoupon($data)
    {
        $coupon = $this->coupon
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

    public function continueToPaySuitcase($data)
    {
        $reservation = $this->suitcaseReservation->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }
        if ($reservation->discount !== null) {
            return $this->responseMsg('Coupon already used for this reservation', null, 400);
        }
        $needToPay = $reservation->total_price_after_vat;

        if (isset($data['code'])) {
            $coupon = $this->coupon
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

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\suitcaseReservation', 'suitcase');

        return $this->responseMsg('success', $result);
    }


    public function checkPaymentSuitcase($data)
    {
        $reservation = $this->suitcaseReservation->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\suitcaseReservation')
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

        $coupon = $this->coupon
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
}
