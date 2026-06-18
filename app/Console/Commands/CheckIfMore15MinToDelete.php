<?php

namespace App\Console\Commands;

use App\Traits\FirebaseNotification;
use Illuminate\Console\Command;

class CheckIfMore15MinToDelete extends Command
{
        use FirebaseNotification;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-if-more-15-min-to-delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check if more than 15 minutes have passed to delete the reservation';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $models = [
            'App\Models\BusReservation',
            'App\Models\OrganizationReservation',
            'App\Models\RestaurantReservation',
            'App\Models\RoomReservation',
            'App\Models\SuitcaseReservation',

        ];


        foreach ($models as $model) {
            $reservations = $this->getReservationToDelete($model);
            foreach ($reservations as $reservation) {
                $reservation->delete();
            }
        }

        $this->info('Reservations older than 15 minutes have been deleted successfully.');

    }


    public function getReservationToDelete($model){

        return $model::where('created_at', '<=', now()->subMinutes(10))->get();

    }

}
