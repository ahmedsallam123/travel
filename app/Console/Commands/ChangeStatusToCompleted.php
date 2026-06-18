<?php

namespace App\Console\Commands;

use App\Models\BusReservation;
use App\Models\BusTime;
use App\Models\OrganizationReservation;
use App\Models\RestaurantReservation;
use App\Models\RoomReservation;
use App\Models\SuitcaseReservation;
use App\Traits\FirebaseNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ChangeStatusToCompleted extends Command
{
    use FirebaseNotification;

    //    to run php artisan :ChangeStatusToCompleted
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'change-status-to-completed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = ' this is for if the time or date for any reservation has passed change status to completed';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {


        $this->updateRoomReservations();
        $this->updateBusReservations('departure_date', 'departure_bus_time_id', 0);
        $this->updateBusReservations('return_date', 'return_bus_time_id', 1);
        $this->updateRestaurantReservations();
        $this->entertainmentReservations();
        $this->suitcaseReservations();

        $this->info('status changed to completed successfully');
    }

    private function updateRoomReservations()
    {
        $roomReservations = RoomReservation::where('process', 1)
            ->where('to', '<', Carbon::now()->format('Y-m-d'))
            ->get();

        foreach ($roomReservations as $reservation) {
            $reservation->update(['process' => 2]);
            // send notification
            $data = [
                'title' => 'reservation',
                'body' => 'your reservation has been completed',
                'reference_id' => $reservation->id,
                'reference_table' => 'room_reservations',
            ];
            $this->sendFcm($data, $reservation->user_id);
        }
    }

    private function updateBusReservations($dateField, $timeField, $isDeparture)
    {
        $busReservations = BusReservation::where('process', 1)
            ->where($dateField, '<=', Carbon::now()->format('Y-m-d'))
            ->where('is_departure', $isDeparture)
            ->get();

        $busTimes = BusTime::whereIn('id', $busReservations->pluck($timeField))->get();
        foreach ($busTimes as $busTime) {
            if ($busTime->to_time < Carbon::now()->format('H:i:s')) {
                foreach ($busReservations as $busReservation) {
                    if ($busReservation->$timeField == $busTime->id) {
                        $busReservation->update(['process' => 2]);
                        // send notification
                        $data = [
                            'title' => 'reservation',
                            'body' => 'your reservation has been completed',
                            'reference_id' => $busReservation->id,
                            'reference_table' => 'bus_reservations',
                        ];
                        $this->sendFcm($data, $busReservation->user_id);
                    }
                }
            }
        }
    }

    public function updateRestaurantReservations()
    {
        $restaurantReservations = RestaurantReservation::where('process', 1)
            ->where('date', '<', Carbon::now()->format('Y-m-d'))
            ->get();
        foreach ($restaurantReservations as $reservation) {
            $reservation->update(['process' => 2]);
            // send notification
            $data = [
                'title' => 'reservation',
                'body' => 'your reservation has been completed',
                'reference_id' => $reservation->id,
                'reference_table' => 'restaurant_reservations',
            ];
            $this->sendFcm($data, $reservation->user_id);
        }
    }

    public function entertainmentReservations()
    {
        $restaurantReservations = OrganizationReservation::where('process', 1)
            ->where('date', '<', Carbon::now()->format('Y-m-d'))
            ->get();
        foreach ($restaurantReservations as $reservation) {
            $reservation->update(['process' => 2]);
            // send notification
            $data = [
                'title' => 'reservation',
                'body' => 'your reservation has been completed',
                'reference_id' => $reservation->id,
                'reference_table' => 'organization_reservations',
            ];
            $this->sendFcm($data, $reservation->user_id);
        }
    }

    public function suitcaseReservations()
    {
        $suitcaseReservations = SuitcaseReservation::where('process', 1)
            ->whereHas('suitcaseTripDate', function ($query) {
                $query->where('to', '<', Carbon::now()->format('Y-m-d'));
            })
            ->get();

        foreach ($suitcaseReservations as $reservation) {
            $reservation->update(['process' => 2]);
            // send notification
            $data = [
                'title' => 'reservation',
                'body' => 'your reservation has been completed',
                'reference_id' => $reservation->id,
                'reference_table' => 'suitcase_reservations',
            ];
            $this->sendFcm($data, $reservation->user_id);
        }
    }
}
