<?php

namespace App\Http\Resources_v2;

use App\Http\Resources_v2\FacilitiesResource;
use App\Models\GeneralSetting;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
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
        $checkTheDiffBetweenTodayAndFromDay = max(1, (strtotime($fromDay) - strtotime($todayDate)) / (60 * 60 * 24));

        $canCancel = $checkTheDiffBetweenTodayAndFromDay >= $days ? Carbon::parse($fromDay)->subDays($days)->format('Y-m-d') : null;

        $bedTypes = [
            1 => 'single',
            2 => 'double',
            3 => 'triple'
        ];
        $is_offered = $this->lodge->is_offered($this);

        $price = $this->price;
        $canApplyOffer = $is_offered && $this->lodge->getOfferData("discount") > 0;
        $price = $canApplyOffer ? $price - ($price * $this->lodge->getOfferData("discount") / 100) : $price;

        return [
            'id' => (int)$this->id,
            'name' => $this->name . ' ' . trns('with bed(s)') . ' ' . trns($bedTypes[$this->beds] ?? 'single'),
            'beds' => (int)$this->beds,
            'diff' => (int)$diff,
            "is_offered" => $this->lodge->is_offered($this),
            'offer_discount' =>  (int) $this->lodge->getOfferData("discount"),
            'price_before_discount' => (float)$this->price * $diff,
            'totalPrice' => (float)($price * $diff),
            'price' => (float)$price,
            'lodge_id' => (int)$this->lodge_id,
            'canCancel' => $canCancel,
            'type' => $bedTypes[$this->type] ?? 'single',
            'recommend' => $this->when($this->recommend_id, function () use ($fromDay, $toDay) {
                return new RoomResource($this->recommend, [
                    'fromDay' => $fromDay,
                    'toDay' => $toDay
                ]);
            }),
            'facilities' => FacilitiesResource::collection($this->modelFacilities->pluck('facility')),
        ];
    }
}
