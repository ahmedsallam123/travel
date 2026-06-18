<?php

namespace App\Console\Commands;

use App\Models\Offer;
use Illuminate\Console\Command;

class CheckOfferStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-offer-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check the status of offers to change it if it is expired';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $expiredOffers=Offer::where('to', '<', now())->get();
        foreach ($expiredOffers as $offer) {
            $offer->status = 0;
            $offer->save();
        }


        $this->info('Offer statuses checked and updated successfully.');
    }
}
