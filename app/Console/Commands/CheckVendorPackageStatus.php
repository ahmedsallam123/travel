<?php

namespace App\Console\Commands;

use App\Models\VendorOfferPackage;
use Illuminate\Console\Command;

class CheckVendorPackageStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check-vendor-package-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check and deactivate expired vendor packages';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $expireVendorPackages=VendorOfferPackage::where('status',1)
            ->where('to', '<', now())
            ->get();


        foreach ($expireVendorPackages as $package) {
            $package->status = 3;
            $package->save();

            $this->info("Package ID {$package->id} has been deactivated.");
        }


        if ($expireVendorPackages->isEmpty()) {
            $this->info('No expired vendor packages found.');
        } else {
            $this->info('Expired vendor packages have been deactivated successfully.');
        }
    }
}
