<?php

namespace App\Console\Commands;

use App\Models\Bus;
use App\Models\BusReservation;
use App\Models\RoomReservation;
use Illuminate\Console\Command;
use App\Models\SuitcaseReservation;
use App\Traits\FirebaseNotification;
use App\Models\RestaurantReservation;
use App\Models\OrganizationReservation;

class CheckIfNotPayToSendNotification extends Command
{
    use FirebaseNotification;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-if-not-pay-to-send-notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check if not paid reservations exist to send notifications';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $models = [
            BusReservation::class,
            OrganizationReservation::class,
            RestaurantReservation::class,
            RoomReservation::class,
            SuitcaseReservation::class,

        ];

        $referenceTables = [
            'bus_reservations',
            'organization_reservations',
            'restaurant_reservations',
            'room_reservations',
            'suitcase_reservations',
        ];


        foreach ($models as $key => $model) {
            $reservations = $this->getReservationToSendNotification($model);
            foreach ($reservations as $reservation) {
                    $this->sendNotificationToUser($reservation, $referenceTables[$key]);

            }
        }

        $this->info('Notifications sent for unpaid reservations.');
    }


    public function getReservationToSendNotification($model)
    {

        $objs = $model::where('process', 0)->where('created_at', '<=', now()->subMinutes(5))->get();
        return $objs;
    }

    public function sendNotificationToUser($reservation, $referenceTable)
    {


        $data = [
            'title' => 'reservation',
            'body' => 'please pay for your reservation because it will be deleted in 5 minutes',
            'reference_id' => $reservation->id,
            'reference_table' => $referenceTable,
        ];
        $this->sendFcm($data, $reservation->user_id);
    }
}
