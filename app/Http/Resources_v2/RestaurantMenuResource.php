<?php

namespace App\Http\Resources_v2;

use App\Models\GeneralSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RestaurantMenuResource extends JsonResource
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

        
        $is_offered = $this->restaurant->is_offered($this);
        $offerDiscount = (float)$this->restaurant->getOfferData("discount");

        
        $finalPriceAfterDiscount = $offerDiscount > 0
            ? $priceWithVat - ($priceWithVat * $offerDiscount / 100)
            : $priceWithVat;

        
        return [
            'id' => (int)$this->id,
            'title' => $this->title,
            'description' => $this->description,
            'image' => getFile($this->image),

            
            'is_offered' => $is_offered,
            'offer_discount' =>  (int) $offerDiscount,

            
            'price_before_discount' => $priceWithVat,                  
            'vat_percentage' => $vatPercentage,                     
            'vat_value' => $vatAmount,                              
            'price_with_vat' => $priceWithVat,                      
            'price_after_discount' => $finalPriceAfterDiscount,     

            
            'total_price' => $finalPriceAfterDiscount * $diff,      
            'price' => $finalPriceAfterDiscount * $diff,      
            'total_price_with_vat' => $finalPriceAfterDiscount * $diff,

            
            'canCancel' => $canCancel,
        ];
    }
}
