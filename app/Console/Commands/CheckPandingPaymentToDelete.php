<?php

namespace App\Console\Commands;

use App\Models\ReservationPayment;
use App\Models\VendorOfferPackage;
use Illuminate\Console\Command;

class CheckPandingPaymentToDelete extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-panding-payment-to-delete';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check pending payments to delete';

    /**
     * Execute the console command.
     *
     * @return int
     */
     public function handle()
    {
        // run every 5 minutes
        $this->info('Checking payment status...');
        $pendingPayments = ReservationPayment::where('payment_status', 0)
            ->where('reservationable_type', 'App\Models\VendorOfferPackage')
            ->where('created_at', '<', now()->subMinutes(15))
            ->get();
        foreach ($pendingPayments as $payment) {
            $vendorOfferPackage = VendorOfferPackage::where('id', $payment->reservationable_id)->first();
            if ($vendorOfferPackage) {
                $vendorOfferPackage->delete();
                $this->info("VendorOfferPackage with ID {$vendorOfferPackage->id} deleted successfully.");

            }
            $payment->delete();
            $this->info("Payment with ID {$payment->id} deleted successfully.");
        }
    }


   
}
