<?php

namespace App\Http\Resources_v2;

use App\Models\GeneralSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class BusTimeResource extends JsonResource
{
    protected $fromDay;
    protected $toDay;

    public function __construct($resource, $dates = [])
    {
        parent::__construct($resource);
        $this->fromDay = $dates['fromDay'] ?? null;
        $this->toDay = $dates['toDay'] ?? null;

    }

    public function toArray($request)
    {


        $one_piece = $this->price;
        $this->price = $this->departure_guest * $this->price;
        
        $basePrice = (float)$this->price;

        if (!$this->resource) {
            return null;
        }

        
        $setting = GeneralSetting::where('key', 'canCancel')->first();
        $days = $setting ? $setting->value : 10;

        
        $fromDay = $this->fromDay ?? $request->query('fromDay');
        $toDay = $this->toDay ?? $request->query('toDay');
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

        
        $is_offered = $this->company->is_offered($this);
        $offerDiscount = (float)$this->company->getOfferData("discount");

        
        $finalPriceAfterDiscount = $offerDiscount > 0
            ? $priceWithVat - ($priceWithVat * $offerDiscount / 100)
            : $priceWithVat;

        return [
            "departure_guest" => $this->departure_guest,
            'id' => (int)$this->id,
            'from_time' => Carbon::parse($this->from_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'to_time' => Carbon::parse($this->to_time)->format(app()->getLocale() == 'ar' ? 'h:i ص' : 'h:i A'),
            'from_day' => $this->from_day,
            'to_day' => $this->to_day,
            'diff' => (int)$diff,

            'is_offered' => $is_offered,
            'offer_discount' =>  (int) $offerDiscount,

            
            'price_before_discount' => $basePrice,                  
            'vat_percentage' => $vatPercentage,                     
            'vat_value' => $vatAmount,                              
            'price_with_vat' => $priceWithVat,                      
            'price_after_discount' => $finalPriceAfterDiscount,     

            
            'total_price' => $finalPriceAfterDiscount * $diff /max(1 , $this->departure_guest),      
            'price' => ($finalPriceAfterDiscount * $diff) /max(1 , $this->departure_guest),  

            'total_price_with_vat' => $finalPriceAfterDiscount * max(1 , $diff),

            'company_id' => (int)$this->company_id,
            'canCancel' => $canCancel,

            'from_station' => $this->fromCompanySituation->name,
            'to_station' => $this->toCompanySituation->name,
        ];
    }
}
