<?php

namespace App\Http\Resources_v2;

use Carbon\Carbon;
use App\Models\GeneralSetting;
use App\Models\ReservationPayment;
use Illuminate\Http\Resources\Json\JsonResource;

class SuitcaseReservationDetailResource extends JsonResource
{


    public function toArray($request)
    {
        $payment = ReservationPayment::where('reservationable_id', $this->id)
            ->where('reservationable_type', 'App\Models\SuitcaseReservation')
            ->first();
        $vat = $this->total_price_after_vat - $this->total_price;


        $days = ($this->getSettingVat('canCancel') ?? 10);

        $todayDate = Carbon::today();
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($this->suitcaseTripDate->from) - strtotime($todayDate)) / (60 * 60 * 24));

        $canCancel = $checkTheDiffBetweenTodayAndFromDay >= $days ? Carbon::parse($this->suitcaseTripDate->from)
            ->subDays($days)->format('Y-m-d') : null;

        $price_with_months = '';
        if (app()->getLocale() == 'ar') {
            $price_with_months = 'شهر ' . $this->months() . ' سعر ' . $this->suitcaseTripDate->suitcase->price_after_discount . ' جنيه ' . ($this->suitcaseTripDate->suitcase->night_count + 1) . ' يوم ' . $this->suitcaseTripDate->suitcase->night_count . ' ليلة';
        } else {
            $price_with_months = 'Month ' . '' . $this->months() . ' ' . 'Price ' . $this->suitcaseTripDate->suitcase->price_after_discount . ' ' . 'EGP' . ' ' . ($this->suitcaseTripDate->suitcase->night_count + 1) . ' ' . 'Days ' . $this->suitcaseTripDate->suitcase->night_count . ' ' . 'Nights';
        }


        return [
            'id' => (int)$this->id,
            'suit_case_reservation' => new BaseSuitcaseReservationResource($this),





            'rule' => $this->suitcaseTripDate->suitcase->rule,
            'night_count' => (int)$this->suitcaseTripDate->suitcase->night_count,
            'total_price' => (int)$this->total_price,
            'vat' => (int)$vat,
            'total_price_after_vat' => (int)$this->total_price_after_vat,

            'canCancel' => $canCancel,
            'price_with_months' => $price_with_months,




        ];
    }

    public function getSettingVat(string $key): ?string
    {
        $setting = GeneralSetting::where('key', $key)->first();
        return $setting ? $setting->value : 14;
    }

    public function months()
    {
        return (int)date('n', strtotime($this->suitcaseTripDate->from));
    }
}
