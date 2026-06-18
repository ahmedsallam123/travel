<?php

namespace App\Services_v2\Api;


use App\Http\Resources_v2\BaseLodgeResource;
use App\Http\Resources_v2\FacilitiesResource;
use App\Http\Resources_v2\LodgeResource;
use App\Http\Resources_v2\MyBaseRoomReservationResource;
use App\Http\Resources_v2\PlaceResource;
use App\Http\Resources_v2\RoomResource;
use App\Models\BusReservationDetail;
use App\Models\ModelFacility;
use App\Models\Place as ObjModel;
use App\Models\ReservationPayment;
use App\Services_v2\BaseService;
use App\Services_v2\Admin\CouponService;
use App\Services_v2\Admin\FacilityService;
use App\Services_v2\Admin\LodgeService;
use App\Services_v2\Admin\PlaceService;
use App\Services_v2\Admin\RoomReservationDetailService;
use App\Services_v2\Admin\RoomReservationService;
use App\Services_v2\vendor\BusReservationService;
use App\Services_v2\vendor\RoomService;
use App\Traits\PayMobTrait;
use Carbon\Carbon;

class ResidenceService extends BaseService
{
    use PayMobTrait;

    public function __construct(
        ObjModel                               $model,
        protected PlaceService $placeService,
        protected FacilityService              $facilityService,
        protected LodgeService                 $lodgeService,
        protected ModelFacility                $modelFacility,
        protected RoomService                  $roomService,
        protected RoomReservationService       $reservationService,
        protected RoomReservationDetailService $roomReservationDetailService,
        protected CouponService                $couponService,
        protected BusReservationService        $busReservationService,
        protected BusReservationDetail         $busReservationDetail
    ) {
        parent::__construct($model);
    }


    public function getPlaces()
    {
        $lodges = $this->lodgeService->model->apply();
        $this->sortByHighestRate($lodges);
        $lodges = $lodges->get();


        $places = $this->placeService->getAll();

        return $this->responseMsg('data fetch successfully', [
            'places' => PlaceResource::collection($places),
            'lodges' => BaseLodgeResource::collection($lodges)
        ]);
    }

    public function getFacilities()
    {

        $facilities = $this->facilityService->model->apply()->where('type', 1)->get();
        return $this->responseMsg('data fetch successfully', FacilitiesResource::collection($facilities));
    }

    public
    function getLodgeDetail($data)
    {
        $lodgeId = $data->query('lodge_id');
        $lodge = $this->lodgeService->model->apply()->where('id', $lodgeId)->first();
        return $this->responseMsg('data fetch successfully', new LodgeResource($lodge));
    }


    public
    function lodgesFilter($request)
    {
        $stars = $request->query('stars');
        $facilityIds = $request->query('facility_id');

        $lodgesQuery = $this->lodgeService->model->apply()->with('modelFacilities');

        if ($stars) {
            foreach ($stars as $star) {
                if (!in_array($star, [1, 2, 3, 4, 5])) {
                    return response()->json(['error' => 'Invalid star value'], 400);
                }
                $lodgesQuery->where('stars', $star);
            }
        }

        if ($facilityIds) {
            foreach ($facilityIds as $facilityId) {
                $lodgesQuery->whereHas('modelFacilities', function ($query) use ($facilityId) {
                    $query->where('facility_id', $facilityId);
                });
            }
        }

        $lodges = $lodgesQuery->get();

        return $this->responseMsg(
            $lodges->isEmpty() ? 'No lodges found' : 'Data fetched successfully',
            LodgeResource::collection($lodges)
        );
    }


    public
    function getLodges($data)
    {
        $filter = $data->query('filter');
        $lat = $data->query('lat');
        $long = $data->query('long');
        $stars = $data->query('stars');
        $facilityIds = $data->query('facility_id');
        $placeId = $data->query('place_id');
        $lodges = $this->lodgeService->model->apply()->with('modelFacilities')->where('place_id', $placeId);

        $this->applyStarsFilter($lodges, $stars);
        $this->applyFacilitiesFilter($lodges, $facilityIds);
        $this->applySorting($lodges, $filter, $lat, $long);

        $result = $lodges->get();

        if ($result->isEmpty()) {
            return $this->responseMsg('No lodges found', null);
        }

        return $this->responseMsg('Data fetched successfully', BaseLodgeResource::collection($result));
    }

    private
    function applyStarsFilter($lodges, $stars)
    {
        if ($stars) {
            foreach ($stars as $star) {
                if (!in_array($star, [1, 2, 3, 4, 5])) {
                    return response()->json(['error' => 'Invalid star value'], 400);
                }
                $lodges->whereIn('stars', $stars);
            }
        }
    }

    private
    function applyFacilitiesFilter($lodges, $facilityIds)
    {
        if ($facilityIds) {
            $lodges->whereHas('modelFacilities', function ($query) use ($facilityIds) {
                $query->whereIn('facility_id', $facilityIds);
            });
        }
    }


    private
    function applySorting($lodges, $filter, $lat, $long)
    {
        switch ($filter) {
            case 'highestRate':
                $this->sortByHighestRate($lodges);
                break;
            case 'lowestRate':
                $this->sortByLowestRate($lodges);
                break;
            case 'highestPrice':
                $this->sortByHighestPrice($lodges);
                break;
            case 'lowestPrice':
                $this->sortByLowestPrice($lodges);
                break;
            case 'nearestDistance':
                $this->sortByNearestDistance($lodges, $lat, $long);
                break;
        }
    }

    private function sortByHighestRate($lodges)
    {
        $lodges->leftJoin('rates', function ($join) {
            $join->on('lodges.id', '=', 'rates.model_id')
                ->where('rates.model_type', 'App\Models\Lodge');
        })
            ->select('lodges.*')
            ->orderBy('rates.average', 'desc');
    }

    private function sortByLowestRate($lodges)
    {
        $lodges->leftJoin('rates', function ($join) {
            $join->on('lodges.id', '=', 'rates.model_id')
                ->where('rates.model_type', 'App\Models\Lodge');
        })
            ->select('lodges.*')
            ->orderBy('rates.average', 'asc');
    }

    private
    function sortByHighestPrice($lodges)
    {
        $lodges->leftJoin('rooms', 'lodges.id', '=', 'rooms.lodge_id')
            ->select('lodges.*')
            ->orderBy('rooms.price', 'desc');
    }

    private
    function sortByLowestPrice($lodges)
    {
        $lodges->leftJoin('rooms', 'lodges.id', '=', 'rooms.lodge_id')
            ->select('lodges.*')
            ->orderBy('rooms.price', 'asc');
    }

    private function sortByNearestDistance($lodges, $lat, $long)
    {
        if ($lat && $long) {
            $lodges->selectRaw(
                "
            lodges.*,
            (6371 * acos(
                cos(radians(?)) *
                cos(radians(SUBSTRING_INDEX(location, ',', 1))) *
                cos(radians(SUBSTRING_INDEX(location, ',', -1)) - radians(?)) +
                sin(radians(?)) *
                sin(radians(SUBSTRING_INDEX(location, ',', 1)))
            )) AS distance",
                [$lat, $long, $lat]
            )
                ->orderBy('distance', 'asc');
        } else {
            return response()->json(['error' => 'Latitude and Longitude are required for nearestDistance sorting'], 400);
        }
    }


    public function getLodgesRooms($data)
    {

        $lodgeId = $data->query('lodge_id');
        $fromDay = $data->query('fromDay');
        $toDay = $data->query('toDay');
        $guest = $data->query('guest');

        $rooms = $this->roomService->model->apply()
            ->where('lodge_id', $lodgeId)
            ->whereDoesntHave('reservations', function ($query) use ($fromDay, $toDay) {
                $query->whereHas('roomReservation', function ($subQuery) use ($fromDay, $toDay) {
                    $subQuery->where(function ($dateQuery) use ($fromDay, $toDay) {
                        $dateQuery->where('from', '<=', $toDay)
                            ->where('to', '>=', $fromDay);
                    });
                });
            })
            ->get();

        //        dd($rooms);
        // IF 1 THEN SINGLE
        // IF 2 THEN DOUBLE
        // IF 3 THEN TRIPLE
        $roomTypes = [
            1 => [0, 1, 2],
            2 => [1, 2],
        ];

        if (isset($roomTypes[$guest])) {
            foreach ($roomTypes[$guest] as $type) {
                $filteredRooms = $rooms->where('type', $type);
                if (!$filteredRooms->isEmpty()) {
                    $rooms = $filteredRooms;
                    break;
                }
            }
        } elseif ($guest >= 3) {
            $rooms = $rooms->whereIn('type', [0, 1, 2]);
        }

        if ($rooms->isEmpty()) {
            return $this->responseMsg('No rooms found', null);
        }


        $rooms = $rooms->map(function ($room) use ($fromDay, $toDay) {
            $room->fromDay = $fromDay;
            $room->toDay = $toDay;
            return $room;
        });

        return $this->responseMsg('data fetched successfully', RoomResource::collection($rooms));
    }

    public function checkDuplicateRecommendedRooms($data)
    {
        $roomIds = $data['room_ids'];
        $fromDay = $data['from'];
        $toDay = $data['to'];

        $rooms = $this->roomService->model->apply()
            ->whereIn('id', $roomIds)
            ->get();

        $recommendedRooms = $rooms->where('recommend_id', '!=', null)
            ->filter(function ($room) use ($roomIds) {
                return in_array($room->recommend_id, $roomIds);
            });


        $recommendedIds = $recommendedRooms->pluck('recommend_id')->toArray();
        $duplicateIds = array_intersect($recommendedIds, $roomIds);

        $newRooms = $rooms->each(function ($room) use ($duplicateIds) {
            if (in_array($room->recommend_id, $duplicateIds)) {
                $room->recommend_id = null;
            }
        });


        $newRoomsWithDays = $newRooms->map(function ($room) use ($fromDay, $toDay) {
            $room->fromDay = $fromDay;
            $room->toDay = $toDay;
            return $room;
        });


        return $this->responseMsg(
            'data fetched successfully',
            RoomResource::collection($newRoomsWithDays)
        );
    }


    // public function addRoomReservation($data)
    // {
    //     $final_price = $this->calculateTotalPrice($data['room_ids'], $data['from'], $data['to']);
    //     $lodge = $this->lodgeService->model
    //         ->apply()->where('id', $this->roomService->model
    //             ->where('id', $data->room_ids[0])->first()->lodge_id)
    //         ->first();



    //     $total_price = $lodge->is_offered() ?
    //         $final_price['total_price_after_discount'] :
    //         $final_price['total_price'];


    //     $roomReservation = [

    //         'from' => $data->from,
    //         'to' => $data->to,
    //         'user_id' => auth('api')->user()->id,
    //         'guest' => $data->guest,
    //         'process' => 0,
    //         'is_offered' => $lodge->is_offered(),
    //         'offer_id' => $lodge->is_offered() ? $lodge->getOfferData("id") : null,
    //         'offer_percentage' => $lodge->is_offered() ? $lodge->getOfferData("discount") : null,
    //         'total_nights' => Carbon::parse($data->from)->diffInDays(Carbon::parse($data->to)),
    //         'total_price' => $total_price,
    //         'total_price_after_vat' => $total_price + ($final_price['total_price'] * (($lodge->vat + $this->getSettingVat('vat_module_1')) / 100)),

    //     ];


    //     $roomReservation = $this->reservationService->createData($roomReservation);

    //     foreach ($data->room_ids as $roomId) {
    //         $roomReservationDetail = [
    //             'room_id' => $roomId,
    //             'room_reservation_id' => $roomReservation->id,
    //         ];
    //         $this->roomReservationDetailService->createData($roomReservationDetail);
    //     }

    //     $data = [
    //         'id' => $roomReservation->id,
    //         'from' => $data->from,
    //         'to' => $data->to,
    //         'guest' => (int)$data->guest,
    //         'lodge' => new BaseLodgeResource($lodge),
    //         'rooms' => RoomResource::collection($lodge->rooms()->whereIn('id', $data->room_ids)->get()),
    //         'total_price' => $total_price,
    //         'vat' =>number_format($roomReservation->total_price_after_vat - $roomReservation->total_price),
    //         'total_price_after_vat' => $final_price['total_price'] * (($lodge->vat + $this->getSettingVat('vat_module_1')) / 100)),



    //     ];
    //     return $this->responseMsg('Room reservation added successfully', $data);
    // }

    public function addRoomReservation($data)
    {
        $final_price = $this->calculateTotalPrice($data->room_ids, $data->from, $data->to);

        $lodge = $this->lodgeService->model
            ->apply()
            ->where('id', $this->roomService->model
                ->where('id', $data->room_ids[0])->first()->lodge_id)
            ->first();

        $total_price = $lodge->is_offered()
            ? $final_price['total_price_after_discount']
            : $final_price['total_price'];

        $vatRate = ($lodge->vat + $this->getSettingVat('vat_module_1')) / 100;
        $total_price_after_vat = $total_price + ($total_price * $vatRate);

        $roomReservation = [
            'from' => $data->from,
            'to' => $data->to,
            'user_id' => auth('api')->user()->id,
            'guest' => $data->guest,
            'process' => 0,
            'is_offered' => $lodge->is_offered(),
            'offer_id' => $lodge->is_offered() ? $lodge->getOfferData("id") : null,
            'offer_percentage' => $lodge->is_offered() ? $lodge->getOfferData("discount") : null,
            'total_nights' => Carbon::parse($data->from)->diffInDays(Carbon::parse($data->to)),
            'total_price' => $total_price,
            'total_price_after_vat' => $total_price_after_vat,
        ];

        $roomReservation = $this->reservationService->createData($roomReservation);

        foreach ($data->room_ids as $roomId) {
            $roomReservationDetail = [
                'room_id' => $roomId,
                'room_reservation_id' => $roomReservation->id,
            ];
            $this->roomReservationDetailService->createData($roomReservationDetail);
        }

        $responseData = [
            'id' => $roomReservation->id,
            'from' => $data->from,
            'to' => $data->to,
            'guest' => (int)$data->guest,
            'lodge' => new BaseLodgeResource($lodge),
            'rooms' => RoomResource::collection($lodge->rooms()->whereIn('id', $data->room_ids)->get()),
            'total_price' => $total_price,
            'vat' => (float) ($total_price_after_vat - $total_price),
            'total_price_after_vat' => $total_price_after_vat,
        ];

        return $this->responseMsg('Room reservation added successfully', $responseData);
    }
    public function calculateTotalPrice($roomIds, $from, $to)

    {
        $rooms = $this->roomService->model->apply()->whereIn('id', $roomIds)->get();
        $lodge = $this->lodgeService->model->apply()->where('id', $rooms->first()->lodge_id)->first();
        $totalPrice = 0;
        $totalPriceAfterDiscount = 0;
        foreach ($rooms as $room) {
            $totalPrice += $room->price * Carbon::parse($from)->diffInDays(Carbon::parse($to));
        }
        if ($lodge->is_offered()) {
            $discount = $lodge->getOfferData("discount");
            $totalPriceAfterDiscount = $totalPrice - ($totalPrice * ($discount / 100));
        }

        return [
            'total_price' => $totalPrice,
            'total_price_after_discount' => $totalPriceAfterDiscount,
        ];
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

    
    public function continueToPay($data)
    {
        $reservation = $this->reservationService->model->find($data['reservation_id']);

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

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\RoomReservation', 'residence');

        return $this->responseMsg('success', $result);
    }

    public function checkPayment($data)
    {
        $reservation = $this->reservationService->model->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\RoomReservation')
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
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))->where('to', '>=', Carbon::now()->format('Y-m-d'))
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
