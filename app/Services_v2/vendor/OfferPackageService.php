<?php

namespace App\Services_v2\vendor;

use App\Models\ReservationPayment;
use App\Models\VendorOfferPackage as ObjModel;
use App\Models\VendorOfferPackage;
use App\Services_v2\Admin\PackageService;
use App\Services_v2\BaseService;
use App\Traits\PayMobTrait;
use Illuminate\Support\Facades\Log;

class OfferPackageService extends BaseService
{

    use PayMobTrait;

    protected string $folder = 'vendor/offer';
    protected string $route = 'offersVendor';
    protected string $bladeName = 'offers';


    public function __construct(
        ObjModel                     $objModel,
        protected PackageService     $packageService,
        protected VendorOfferPackage $vendorOfferPackage,
        protected ReservationPayment $reservationPayment,
    ) {
        parent::__construct($objModel);
    }

    public function index()
    {

        $isAuthHasPendingSubscription = $this->model
            ->where('vendor_id', auth('vendor')->user()->id)
            ->where('status', 0)
            ->exists();
        return view('vendor.offer_packages.index', [
            'packages' => $this->packageService->model->apply()->get(),
            'subscription' => $this->model->where('vendor_id', auth('vendor')->user()->id)
                ->where('status', 1)->first(),
            'title' => trns('packages'),
            'isAuthHasPendingSubscription' => $this->getAuthSubscription(0),
            'isAuthHasActiveSubscription' => $this->getAuthSubscription(1)
        ]);
    }


    private function getAuthSubscription($status)
    {
        return $this->model
            ->where('vendor_id', auth('vendor')->user()->id)
            ->where('status', $status)
            ->exists();
    }

    public function subscribe($request)
    {


        $id = $request->package_id;
        $user = auth('vendor')->user();
        $package = $this->packageService->getById($id);
        $oldPackage = $this->model
            ->where('vendor_id', $user->id)
            ->where('status', 0)
            ->where('package_id', $id)->first();


        if ($oldPackage) {
            return response()->json(['status' => 400, 'message' => trns('pending_subscription_for_package')]);
        }


        if ($package) {
            $subscription = $this->model::create([
                'package_id' => $id,
                'vendor_id' => $user->id,
                'price' => $package->price,
                'from' => now(),
                'to' => now()->addDays($package->period),
            ]);

            $price_after_discount = $package->price != 0 ? $package->price - ($package->price * $package->discount / 100) : $package->price;
            if ($price_after_discount <= 0) {
                $subscription->status = 1;
                $subscription->save();
                return redirect()->back()->with('success', trns('Subscription created successfully.'));
            }
            $url = $this->generatePaymentUrl($price_after_discount, $subscription->id, 'App\Models\VendorOfferPackage', 'other');


            return response()->json([
                'status' => 200,
                'payment_url' => $url['payment_url'],
            ]);
        } else {
            return response()->json(['status' => 404, 'message' => trns('Package not found.')]);
        }
    }

    public function create()
    {
        return view("{$this->folder}/parts/create", [
            'storeRoute' => route("{$this->route}.store"),
        ]);
    }









    public function paymentCallback($request)
    {

        $this->checkPaymentStatus($request->input('obj.order.id'));
        $orderId = $request->input('obj.order.id');
        $VendorPackageId =  $this->reservationPayment->where('reference_id', $orderId)
            ->where('reservationable_type', 'App\Models\VendorOfferPackage')
            ->first()->reservationable_id;

        $this->vendorOfferPackage->where('id', $VendorPackageId)->update(['status' => 1]);

        Log::info("Payment successful for order ID: {$orderId}");
    }
}
