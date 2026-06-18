<?php

namespace App\Http\Resources_v2;

use App\Models\GeneralSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class WayServiceResource extends JsonResource
{

    public function toArray($request)
    {

        if (!$this->resource) {
            return null;
        }

        $basePrice = (float)($this->price ?? 0);

        
        $setting = GeneralSetting::where('key', 'canCancel')->first();
        $days = $setting ? (int)$setting->value : 10;

        $fromDay = $this->fromDay ?? $request->query('fromDay');
        $toDay   = $this->toDay ?? $request->query('toDay');

        $diff = 1;
        if ($fromDay && $toDay && strtotime($fromDay) && strtotime($toDay)) {
            $diff = max(1, (strtotime($toDay) - strtotime($fromDay)) / (60 * 60 * 24));
        }

        $todayDate = Carbon::today()->format('Y-m-d');
        $checkTheDiffBetweenTodayAndFromDay = ($fromDay && strtotime($fromDay))
            ? max(1, (strtotime($fromDay) - strtotime($todayDate)) / (60 * 60 * 24))
            : 1;

        $canCancel = ($fromDay && $checkTheDiffBetweenTodayAndFromDay >= $days)
            ? Carbon::parse($fromDay)->subDays($days)->format('Y-m-d')
            : null;

        $vatPercentage = (float)(GeneralSetting::where("key", "vat_module_3")->value('value') ?? 0);
        $vatAmount     = ($basePrice * $vatPercentage) / 100;
        $priceWithVat  = $basePrice + $vatAmount;

        $is_offered   = $this->organization->is_offered();
        
        $offerDiscount = $this->organization->getOfferData("discount") ;

        $finalPriceAfterDiscount = $is_offered
            ? $priceWithVat - ($priceWithVat * $offerDiscount / 100)
            : $priceWithVat;

        // Location
        $coordinates = latAndLong($this->location) ?? (object)['latitude' => null, 'longitude' => null];
        $latitude    = $coordinates->latitude;
        $longitude   = $coordinates->longitude;

        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'price' => $this->price, // original price from DB
            'is_offered' => $is_offered,
            'offer_discount' =>  (int) (float) round($offerDiscount, 2),

            'price_before_discount' => (float) round($priceWithVat, 2),
            'vat_percentage' => (float) round($vatPercentage, 2),
            'vat_value' => (float) round($vatAmount, 2),
            'price_with_vat' => (float) round($priceWithVat, 2),

            'price_after_discount' => (float) round($finalPriceAfterDiscount, 2),

            'total_price' => (float) round(($finalPriceAfterDiscount * $diff), 2),

            'price' => (float) round(($finalPriceAfterDiscount * $diff), 2),

            'total_price_with_vat' => (float) round((($finalPriceAfterDiscount * $diff) * (1 + $vatPercentage / 100)), 2),
        ];


    }
}
