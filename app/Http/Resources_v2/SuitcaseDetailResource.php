<?php

namespace App\Http\Resources_v2;

use Illuminate\Http\Resources\Json\JsonResource;

class SuitcaseDetailResource extends JsonResource
{

    public function toArray($request)
    {
        $price_with_months = '';
        if (app()->getLocale() == 'ar') {
            $price_with_months = 'شهر ' . $this->months() . ' سعر ' . $this->price_after_discount() . ' جنيه ' . ($this->night_count + 1) . ' يوم ' . $this->night_count . ' ليلة';
        } else {
            $price_with_months = 'Month ' . '' . $this->months() . ' ' . 'Price ' . $this->price_after_discount() . ' ' . 'EGP' . ' ' . ($this->night_count + 1) . ' ' . 'Days ' . $this->night_count . ' ' . 'Nights';
        }

        return [
            'id' => (int)$this->id,
            'title' => $this->title,
            'image' => getFile($this->image),
            'price' => (int)$this->price,
            'rules' => $this->rules,
            'discount' => $this->discount,
            'price_after_discount' => $this->price_after_discount(),
            'night_count' => (int)$this->night_count,
            'description' => $this->description,
            'price_with_months' => $price_with_months,
            'starts_dates' => suitcaseTripDatesResource::collection($this->suitcaseTripDates()
                ->where('from', '>=', now()->format('Y-m-d'))
                ->whereColumn('used', '<', 'subscriber_count')
                ->get()),

        ];
    }
    public function price_after_discount()
    {
        return $this->discount !== 0 ? $this->price - ($this->price * $this->discount / 100) : $this->price;
    }


    public function months()
    {
        $suitcaseTripDates = $this->suitcaseTripDates()
            ->where('to', '>=', now()->format('Y-m-d'))
            ->whereColumn('used', '<', 'subscriber_count')
            ->pluck('from')
            ->toArray();

        $months = array_map(function ($date) {
            return (int)date('n', strtotime($date));
        }, $suitcaseTripDates);

        return implode(',', array_unique($months));
    }
}
