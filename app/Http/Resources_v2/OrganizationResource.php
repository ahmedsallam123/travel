<?php

namespace App\Http\Resources_v2;

use App\Models\GeneralSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    protected $fromDay;
    protected $toDay;

    public function __construct($resource, $dates = [])
    {
        parent::__construct($resource);
        $this->fromDay = $dates['fromDay'] ?? null;
        $this->toDay   = $dates['toDay'] ?? null;
    }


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

        $is_offered   = method_exists($this->resource, 'is_offered') ? $this->resource->is_offered() : false;
        
        $offerDiscount = method_exists($this->resource, 'getOfferData') ? (float)$this->resource->getOfferData("discount") : 0;

        $finalPriceAfterDiscount = $is_offered
            ? $priceWithVat - ($priceWithVat * $offerDiscount / 100)
            : $priceWithVat;

        // Location
        $coordinates = latAndLong($this->location) ?? (object)['latitude' => null, 'longitude' => null];
        $latitude    = $coordinates->latitude;
        $longitude   = $coordinates->longitude;

        return [
            'id'    => (int)$this->id,
            'name'  => $this->name,
            'about' => $this->about,
            'logo'  => getFile($this->logo),

            // Ratings & Favorites
            'users' => $this->rate?->where('model_id', $this->id)
                                  ->where('model_type', 'App\Models\Organization')
                                  ->count() ?? 0,

            'rate'  => $this->rate?->where('model_id', $this->id)
                                  ->where('model_type', 'App\Models\Organization')
                                  ->avg('average') ?? 0,

            'is_fav' => auth('api')->check() && $this->fav?->where('user_id', auth('api')->id())
                                                         ->where('model_id', $this->id)
                                                         ->where('model_type', 'App\Models\Organization')
                                                         ->first(),

            // Offers & Pricing
            'is_offered'            => $is_offered,
            'offer_discount'        => $offerDiscount,
           


            // Rules & Details
            'rule'       => $this->rule,
            'latitude'   => $latitude,
            'longitude'  => $longitude,

            // Relations
            'wayServiceCategory' => $this->wayServices
                ? GetWayServiceCategoryResource::collection(
                    $this->wayServices?->pluck('wayServiceCategory')->filter()->unique('id')
                )
                : [],

            'way_services' => WayServiceResource::collection($this?->wayServices),
            'media'        => MediaResource::collection($this->media),
            'hours'        => OrganizationHoursResource::collection($this->times),

            // Cancellation info
            'can_cancel_until' => $canCancel,
        ];
    }
}
