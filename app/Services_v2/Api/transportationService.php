<?php

namespace App\Services_v2\Api;


use App\Http\Resources_v2\BusChairResource;
use App\Http\Resources_v2\BusResource;
use App\Http\Resources_v2\CompanyResource;
use App\Http\Resources_v2\CompanySituationResource;
use App\Models\BusReservationDetail;
use App\Models\Company as ObjModel;
use App\Models\GeneralSetting;
use App\Models\ReservationPayment;
use App\Services_v2\Admin\CouponService;
use App\Services_v2\BaseService;
use App\Services_v2\vendor\BusChairService;
use App\Services_v2\vendor\BusReservationService;
use App\Services_v2\vendor\BusService;
use App\Services_v2\vendor\BusTimeService;
use App\Services_v2\vendor\CompanySituationService;
use App\Traits\NearestDistance;
use App\Traits\PayMobTrait;
use Carbon\Carbon;
use Exception;

class transportationService extends BaseService
{
    use PayMobTrait, NearestDistance;

    public function __construct(
        ObjModel                          $model,
        protected CompanySituationService $companySituationService,
        protected BusService              $busService,
        protected BusTimeService          $busTimeService,
        protected BusReservationService   $busReservationService,
        protected BusChairService         $busChairService,
        protected BusReservationDetail    $busReservationDetail,
        protected CouponService           $couponService,


    ) {
        parent::__construct($model);
    }

    public function getCompanies($data)
    {

        $companies = $this->sortByNearestDistance($this->model->apply(), $data['lat'], $data['long']);
        return $this->responseMsg('data', CompanyResource::collection($companies->get()));
    }


    public function getCompanyStation($data)
    {
        $companySituation = $this->sortByNearestDistance($this->companySituationService->model->apply()->where('company_id', $data['company_id']), $data['lat'], $data['long']);

        return $this->responseMsg('data', CompanySituationResource::collection($companySituation->get()));
    }


    public function getAvailableBuses($data)
    {
        $companyId = $data['company_id'];
        $departureDate = date('l', strtotime($data['departure_date']));
        // dd($departureDate);
        $returnDate = isset($data['return_date']) ? date('l', strtotime($data['return_date'])) : null;
        $fromCompanySituationId = $data['from_company_situation_id'];
        $toCompanySituationId = $data['to_company_situation_id'];
        $isDeparture = $data['is_departure'];
        $departure_guest = $data['departure_guests'];
        $return_guest = $data['return_guests'] ?? null;

        // Get all buses with their times for the departure
        $departureBusTimes = $this->busTimeService->model
            ->whereHas('bus', function ($query) use ($companyId) {
                $query->where('company_id', $companyId);
            })
            ->where('from_company_situation_id', $fromCompanySituationId)
            ->where('to_company_situation_id', $toCompanySituationId)
            ->where('from_day', $departureDate)
            ->with('bus')
            ->get();

        if ($departureBusTimes->isEmpty()) {
            return $this->responseMsg('No available buses found for departure', null);
        }

        // Group bus times by bus_id
        $groupedBusTimes = $departureBusTimes->groupBy('bus_id');
        $result = collect();

        foreach ($groupedBusTimes as $busId => $departureTimes) {
            $bus = $departureTimes->first()->bus;

            // Check departure reservations for all times of this bus
            $departureReservations = $this->busReservationService->model
                ->whereIn('departure_bus_time_id', $departureTimes->pluck('id'))
                ->where('departure_date', $data['departure_date'])
                ->whereIn('process', [0, 1, 2, 3])
                ->pluck('id');

            $departureReservedChairs = $this->busReservationDetail
                ->whereIn('bus_reservation_id', $departureReservations)
                ->pluck('bus_chair_id');

            $departureAvailableChairs = $this->busChairService->model
                ->where('bus_id', $busId)
                ->whereNotIn('id', $departureReservedChairs)
                ->count();

            if ($departure_guest > $departureAvailableChairs) {
                continue;
            }

            $returnTimes = null;
            if ($isDeparture) {
                $returnTimes = $this->busTimeService->model
                    ->where('from_day', $returnDate)
                    ->where('from_company_situation_id', $toCompanySituationId)
                    ->where('to_company_situation_id', $fromCompanySituationId)
                    ->where('bus_id', $busId)
                    ->get();

                if ($returnTimes->isEmpty()) {
                    continue;
                }

                // Check return reservations
                $returnReservations = $this->busReservationService->model
                    ->whereIn('return_bus_time_id', $returnTimes->pluck('id'))
                    ->where('return_date', $data['return_date'])
                    ->where('departure_date', $data['departure_date'])
                    ->whereIn('process', [0, 1, 2, 3])
                    ->pluck('id');

                $returnReservedChairs = $this->busReservationDetail
                    ->whereIn('bus_reservation_id', $returnReservations)
                    ->pluck('bus_chair_id');

                $returnAvailableChairs = $this->busChairService->model
                    ->where('bus_id', $busId)
                    ->whereNotIn('id', $returnReservedChairs)
                    ->count();

                if ($return_guest > $returnAvailableChairs) {
                    continue;
                }
            }


           foreach ($departureTimes as &$time) {
                $time['departure_guest'] =  $departure_guest;
            }
            // return $departureTimes;


            $result->push(new BusResource(
                $bus,
                $departureTimes,
                $returnTimes
            ));
        }

        if ($result->isEmpty()) {
            return $this->responseMsg('No available buses found for the requested number of guests', null);
        }

        return $this->responseMsg('data', $result);
    }


    public function addBusReservation($data)
    {
        $departureBusTimeId = $data['departure_bus_time_id'];
        $departureDate = $data['departure_date'];
        $departureGuests = $data['departure_guests'];
        $isDeparture = $data['is_departure'];
        $returnDate = $data['return_date'] ?? null;
        $returnBusTimeId = $data['return_bus_time_id'] ?? null;
        $returnGuests = $data['return_guests'] ?? null;
        $departureBusTime = $this->busTimeService->model->find($departureBusTimeId);
        $returnBusTime = $isDeparture ? $this->busTimeService->model->find($returnBusTimeId) : null;
        $departBus = $this->busService->model->find($departureBusTime->bus_id);
        $returnBus = $isDeparture ? $this->busService->model->find($returnBusTime->bus_id) : null;

        $departureVat = $this->getVat($departBus);
        $returnVat = $isDeparture ? $this->getVat($returnBus) : null;

        if ($this->departureHasAvailableChairs($departureBusTimeId, $departureDate)->count() < $departureGuests) {
            return $this->responseMsg('Not enough available chairs in departure bus', null);
        }

        // compare number of guests  in departure and return to get which guests  has double trip to add discount of double trip


        if ($isDeparture) {
            $totalPrice = (abs($departureGuests - $returnGuests)) * $departureBusTime->price;

            $discount = GeneralSetting::where('key', 'double_trip_discount')->first()->value;
            $returnTripGuests = min($returnGuests, $departureGuests);


            $totalPriceOfReturnTrip = $returnTripGuests * 2 * $returnBusTime->price;
            $totalPriceOfReturnTripAfterDiscount = $totalPriceOfReturnTrip - ($totalPriceOfReturnTrip * $discount / 100);
            $totalPrice += $totalPriceOfReturnTripAfterDiscount;
        } else {

            $totalPrice = $departureGuests * $departureBusTime->price;
        }


        $totalPriceAfterVat = $totalPrice + ($totalPrice * $departureVat / 100);
        if ($isDeparture) {
            $totalPriceAfterVat += $totalPrice * $returnVat / 100;
        }


        $reservation = $this->busReservationService->model->create([
            'departure_bus_time_id' => $departureBusTimeId,
            'return_bus_time_id' => $isDeparture ? $returnBusTimeId : null,
            'departure_date' => $departureDate,
            'return_date' => $returnDate,
            'total_price_after_vat' => $totalPriceAfterVat,
            'total_price' => $totalPrice,
            'departure_guests' => $departureGuests,
            'return_guests' => $returnGuests,
            'is_departure' => $isDeparture,
            'process' => 0,
            'user_id' => auth()->id(),
            'reference_id' => strtoupper(uniqid()) . Carbon::now()->format('YmdHis')
        ]);

        $this->storeReservationDetails($reservation->id, $departureBusTimeId, $departureGuests, $departureDate, 'departure');

        if ($isDeparture) {
            if ($this->returnHasAvailableChairs($returnBusTimeId, $returnDate)->count() < $returnGuests) {
                return $this->responseMsg('Not enough available chairs in return bus', null);
            }
            $this->storeReservationDetails($reservation->id, $returnBusTimeId, $returnGuests, $returnDate, 'return');
        }

        $data = [
            'id' => (int)$reservation->id,
            'total_price' => $totalPrice,
            'rule' => '<p><strong>' . $reservation->form_bus_time->bus->company->rule . '</strong></p>',
            'vat' => $totalPriceAfterVat - $totalPrice,
            'total_price_after_vat' => $totalPriceAfterVat,
            'departureReservedChairsNumber' => BusChairResource::collection($this->getDepartureReservedChairs($reservation->id, $departureBusTimeId)),
            'returnReservedChairsNumber' => $isDeparture ? BusChairResource::collection($this->getReturnReservedChairs($reservation->id, $returnBusTimeId)) : null
        ];

        return $this->responseMsg('data fetch successfully', $data);
    }

    private function storeReservationDetails($reservationId, $busTimeId, $guests, $date, $type)
    {
        $availableChairs = $type === 'departure' ? $this->departureHasAvailableChairs($busTimeId, $date) : $this->returnHasAvailableChairs($busTimeId, $date);
        $availableChairIds = $availableChairs->pluck('id')->toArray();

        for ($i = 0; $i < $guests; $i++) {
            $this->busReservationDetail->create([
                'bus_reservation_id' => $reservationId,
                $type . '_bus_time_id' => $busTimeId,
                'bus_chair_id' => $availableChairIds[$i]
            ]);
        }
    }

    private function departureHasAvailableChairs($departureBusTimeId, $departureDate)
    {
        $departureReservedChairs = $this->busReservationDetail
            ->whereIn('bus_reservation_id', $this->busReservationService->model->where('departure_bus_time_id', $departureBusTimeId)
                ->where('departure_date', $departureDate)
                ->whereIn('process', [0, 1, 2, 3])
                ->pluck('id'))
            ->where('return_bus_time_id', null)
            ->pluck('bus_chair_id');

        return $this->busChairService->model
            ->where('bus_id', $this->busTimeService->model->find($departureBusTimeId)->bus_id)
            ->whereNotIn('id', $departureReservedChairs);
    }

    private function returnHasAvailableChairs($returnBusTimeId, $returnDate)
    {
        $returnReservedChairs = $this->busReservationDetail
            ->whereIn('bus_reservation_id', $this->busReservationService->model->where('return_bus_time_id', $returnBusTimeId)
                ->where('return_date', $returnDate)
                ->whereIn('process', [0, 1, 2, 3])
                ->pluck('id'))
            ->where('departure_bus_time_id', null)
            ->pluck('bus_chair_id');

        return $this->busChairService->model
            ->where('bus_id', $this->busTimeService->model->find($returnBusTimeId)->bus_id)
            ->whereNotIn('id', $returnReservedChairs);
    }

    private function getVat($bus)
    {
        return $bus->company->vat +  $this->getSettingVat('vat_module_Transportation');
    }

    private function getDepartureReservedChairs($reservationId, $departureBusTimeId)
    {
        $reservedChairIds = $this->busReservationDetail->where('bus_reservation_id', $reservationId)
            ->where('return_bus_time_id', null)
            ->where('departure_bus_time_id', $departureBusTimeId)
            ->pluck('bus_chair_id');
        return $this->busChairService->model->whereIn('id', $reservedChairIds)->get();
    }

    private function getReturnReservedChairs($reservationId, $returnBusTimeId)
    {
        $reservedChairIds = $this->busReservationDetail->where('bus_reservation_id', $reservationId)
            ->where('departure_bus_time_id', null)
            ->where('return_bus_time_id', $returnBusTimeId)
            ->pluck('bus_chair_id');
        return $this->busChairService->model->whereIn('id', $reservedChairIds)->get();
    }









    public function getAvailableChairs($data)
    {
        $fromBusTimeId = $data['departure_bus_time_id'];
        $toBusTimeId = $data['return_bus_time_id'];
        $departureDate = $data['departure_date'];
        $returnDate = $data['return_date'] ?? null;
        $isDeparture = $data['is_departure'];

        // get bus time
        $FromBusTime = $this->busTimeService->model->find($fromBusTimeId);
        $fromBus = $this->busService->model->find($FromBusTime->bus_id);

        // get bus chairs
        $fromBusChairs = $this->busChairService->model->where('bus_id', $fromBus->id)->get();
        $FromBusTimeReservations = $this->busReservationService->model->where('bus_time_id', $fromBusTimeId)
            ->where('date', $departureDate)
            ->whereIn('process', [0, 1, 2, 3])
            ->get();

        if ($isDeparture && $returnDate) {
            $ToBusTime = $this->busTimeService->model->find($toBusTimeId);
            $toBus = $this->busService->model->find($ToBusTime->bus_id);
            $toBusChairs = $this->busChairService->model->where('bus_id', $toBus->id)->get();


            $returnBusTime = $this->busTimeService->model
                ->where('bus_id', $ToBusTime->bus_id)
                ->where('from_day', date('l', strtotime($returnDate)))
                ->where('from_company_situation_id', $ToBusTime->from_company_situation_id)
                ->where('to_company_situation_id', $ToBusTime->to_company_situation_id)
                ->first();

            $returnBusTimeReservations = $this->busReservationService->model->where('bus_time_id', $returnBusTime->id)
                ->where('date', $returnDate)
                ->whereIn('process', [0, 1, 2, 3])
                ->get();

            $data = [
                'departure' => $FromBusTimeReservations,
                'return' => $returnBusTimeReservations ?? collect()
            ];
        } else {
            $data = [
                'departure' => $FromBusTimeReservations,
                'return' => collect()
            ];
        }

        $reservedIds = $data['departure']->pluck('id')->merge($data['return']->pluck('id'));
        $reservationDetails = $this->busReservationDetail->whereIn('bus_reservation_id', $reservedIds)->get();
        $reservationDetailsChairs = $reservationDetails->pluck('bus_chair_id')->toArray();
        $reservedChairs = $fromBusChairs->filter(function ($chair) use ($reservationDetailsChairs) {
            return in_array($chair->id, $reservationDetailsChairs);
        })->pluck('number')->toArray();

        $availableChairs = $fromBusChairs->filter(function ($chair) use ($reservedChairs) {
            return !in_array($chair->number, $reservedChairs);
        });

        $data = [
            'departure' => BusChairResource::collection($fromBusChairs),
            'return' => $isDeparture !== '0' ? BusChairResource::collection($availableChairs) : null
        ];

        return $this->responseMsg('data found successfully', $data);
    }


    public function checkTransportationCoupon($data)
    {
        $coupon = $this->couponService->model
            ->where('code', $data['code'])
            ->where('from', '<=', Carbon::now()->format('Y-m-d'))->where('to', '>=', Carbon::now()->format('Y-m-d'))
            ->whereColumn('used', '<', 'limit')
            ->where('module_id', $data['module_id'])
            ->first();
        if (!$coupon) {
            return $this->responseMsg('Coupon not found', null, 404);
        }
        $price_after_discount = $data['amount'] * (1 - ($coupon->value / 100));

        return $this->responseMsg('Coupon found', $price_after_discount);
    }


    public function continueToPayTransportation($data)
    {
        $reservation = $this->busReservationService->model->find($data['reservation_id']);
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
                ->where('from', '<=', Carbon::now()->format('Y-m-d'))->where('to', '>=', Carbon::now()->format('Y-m-d'))
                ->whereColumn('used', '<', 'limit')
                ->where('module_id', $data['module_id'])
                ->first();

            if (!$coupon) {
                return $this->responseMsg('Coupon not found', null, 404);
            }

            $needToPay *= (1 - ($coupon->value / 100));
        }

        $result = $this->generatePaymentUrl($needToPay, $reservation->id, 'App\Models\BusReservation', 'transportation');

        return $this->responseMsg('success', $result);
    }

    public function checkPaymentTransportation($data)
    {
        $reservation = $this->busReservationService->model->find($data['reservation_id']);
        if (!$reservation) {
            return $this->responseMsg('Reservation not found', null, 404);
        }

        $payment = ReservationPayment::where('reservationable_id', $reservation->id)
            ->where('reservationable_type', 'App\Models\BusReservation')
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
}
