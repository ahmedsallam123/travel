<?php

use App\Http\Controllers\Vendor\OfferPackageController;
use App\Http\Controllers\Vendor\AuthController;
use App\Http\Controllers\Vendor\ContactUsController;
use App\Http\Controllers\Vendor\RoomController;
use App\Http\Controllers\Vendor\BusChairController;
use App\Http\Controllers\Vendor\BusController;
use App\Http\Controllers\Vendor\CarController;
use App\Http\Controllers\Vendor\CarDriverController;
use App\Http\Controllers\Vendor\BusTimeController;
use App\Http\Controllers\Vendor\CompanySituationController;
use App\Http\Controllers\Vendor\SettingController;
use App\Http\Controllers\Vendor\SuitcaseController;
use App\Http\Controllers\Vendor\HomeController;
use App\Http\Controllers\Vendor\LodgeRuleController;
use App\Http\Controllers\Vendor\OfferController;
use App\Http\Controllers\Vendor\RestaurantMenuCategoryController;
use App\Http\Controllers\Vendor\VendorOrganizationHourController;
use App\Http\Controllers\Vendor\VendorProfileController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;


/*
|--------------------------------------------------------------------------
| Vendor Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "Vendor" middleware group. Now create something great!
|
*/


Route::group(
    [

        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/partner', [AuthController::class, 'index'])->name('vendor.login');
        

        Route::group(['prefix' => 'vendor'], function () {
            Route::Post('login', [AuthController::class, 'login'])->name('vendor.login.submit');
            Route::post('/vednor/2fa/verify', [AuthController::class, 'verify2fa'])->name('vednor.2fa.verify');

            Route::get('showForgetPassword', [AuthController::class, 'showForgetPassword'])->name('vendor.showForgetPassword');
            Route::POST('ForgetPassword', [AuthController::class, 'ForgetPassword'])->name('vendor.forgetPassword');
            Route::post('vendorVerifyOtp', [AuthController::class, 'verifyOtp'])->name('vendor.verifyOtp');
            Route::post("vendorUpdatePass", [AuthController::class, 'UpdatePassword'])->name("updateVendorPass");


            Route::group(['middleware' => ['auth:vendor', 'vendor']], function () {
                Route::get('secure_settings', [SettingController::class, 'secure_settings'])->name('secure_settings.index');
                Route::post('secure/update', [SettingController::class, 'secure_update'])->name('secure_settings.update');
                Route::post('secure/disable', [SettingController::class, 'secure_disable'])->name('secure_settings.disable');

                Route::get('/lodgeSelected/{id}', [LodgeRuleController::class, 'getLodge'])->name('lodges.get');
                #============================ Home ====================================
                Route::get('homeVendor', [HomeController::class, 'index'])->name('vendorHome');
                #============================ vendor profile ====================================
                Route::get('vendor/profile', [VendorProfileController::class, 'myProfile'])->name('vendor.profile');
                Route::get('vendor/editProfile', [VendorProfileController::class, 'editProfile'])->name('vendor.editProfile');
                Route::post('vendor/updateProfile', [VendorProfileController::class, 'updateProfile'])->name('vendor.updateProfile');
                #============================ offer ====================================
                Route::resourceWithDeleteSelected('offersVendor', OfferController::class);
                Route::get('getCategoryModule', [OfferController::class, 'getCategoryModule'])->name('getCategoryModule');
                #============================ OrganizationHours ====================================
                Route::resourceWithDeleteSelected('OrganizationHours', VendorOrganizationHourController::class);
                Route::get('OrganizationTimeShow/{id}', [VendorOrganizationHourController::class, 'OrganizationTimeShow'])->name('OrganizationTimeShow');
                Route::PUT('OrganizationTimeUpdate/{organization_id}', [VendorOrganizationHourController::class, 'OrganizationTimeUpdate'])->name('OrganizationTimeUpdate');
                Route::resourceWithDeleteSelected('VendorOrganization_reservations', \App\Http\Controllers\Vendor\OrganizationReservationController::class);
                #============================ contactUs====================================
                Route::get("contactUs", [ContactUsController::class, 'index'])->name('VendorContactUs');
                Route::post("contactUs/accept", [ContactUsController::class, 'accept'])->name('VendorContactUs.accept');
                Route::post("contactUs/refuse", [ContactUsController::class, 'refuse'])->name('VendorContactUs.refuse');
                #============================ offer ====================================
                Route::resourceWithDeleteSelected('suitcaseVendor', SuitcaseController::class);
                #============================ bus ====================================

                #============================ restaurants ====================================
                Route::resourceWithDeleteSelected('vendorRestaurants', \App\Http\Controllers\Vendor\RestaurantVendorController::class);
                Route::get('RestaurantTimeShow/{id}', [\App\Http\Controllers\Vendor\RestaurantVendorController::class, 'RestaurantTimeShow'])->name('RestaurantTimeShow');
                Route::post('RestaurantTimeStore/{bus_id}', [\App\Http\Controllers\Vendor\RestaurantVendorController::class, 'RestaurantTimeStore'])->name('RestaurantTimeStore');
                #============================ restaurantVendorReservation ====================================
                Route::resourceWithDeleteSelected('restaurantVendorReservation', \App\Http\Controllers\Vendor\RestaurantReservationController::class);
                #============================ restaurantVendorReservation ====================================
                Route::resourceWithDeleteSelected('VendorRoomReservation', \App\Http\Controllers\Vendor\RoomReservationController::class);
                #============================ BussVendorReservation ====================================
                Route::resourceWithDeleteSelected('VendorBussReservation', \App\Http\Controllers\Vendor\BusReservationController::class);
                #============================ restaurant menu ====================================
                Route::resourceWithDeleteSelected('restaurant_menu_categories', RestaurantMenuCategoryController::class);
                Route::resourceWithDeleteSelected('restaurant_menu', \App\Http\Controllers\Vendor\VendorRestaurantMenuController::class);
                #============================ restaurant menu ====================================

                #============================ offer ====================================
                Route::get('lodgeRules', [LodgeRuleController::class, 'index'])->name('lodgeRules.index');
                Route::any('lodgeRulesUpdate/{id}', [LodgeRuleController::class, 'update'])->name('lodgeRulesUpdate');
                #============================ company situations ====================================
                Route::resourceWithDeleteSelected('company_situations', CompanySituationController::class);
                #============================ setting ====================================
                Route::resourceWithDeleteSelected('vendorSetting', SettingController::class);
                Route::POST('vendorSetting/store', [SettingController::class, 'store'])->name("vendorSettingStore");
                Route::POST('vendorSetting/update/{id}/', [SettingController::class, 'update'])->name('vendorSettingUpdate');
                

                #============================ packages ====================================
                Route::resourceWithDeleteSelected('offers_packages', OfferPackageController::class);
                Route::get('offer_packages/{id}/edit', [OfferPackageController::class, 'edit'])->name('offer_packages.edit');
                #============================ Buses ====================================
                Route::resourceWithDeleteSelected('buses', BusController::class);
                Route::get('busTime/{id}', [BusController::class, 'busTimeShow'])->name('busTimeShow');
                Route::post('busTimeStore/{bus_id}', [BusController::class, 'busTimeStore'])->name('busTimeStore');
                Route::resourceWithDeleteSelected('busTime', BusTimeController::class);
                Route::get('company_situation', [BusController::class, 'company_situation'])->name('company_situation');
                
                #============================ cars ====================================
                Route::resourceWithDeleteSelected('cars', CarController::class);
                Route::resourceWithDeleteSelected('cars_driver', CarDriverController::class);
                Route::get('cars/{id}/prices',[CarController::class, 'getPrices'])->name('cars.prices');
                #============================ CarsVendorReservation ====================================
                Route::resourceWithDeleteSelected('VendorCarsReservation', \App\Http\Controllers\Vendor\CarReservationController::class);
                
                #============================ Bus chairs ====================================
                Route::resourceWithDeleteSelected('bus_chairs', BusChairController::class);
                #============================ wayService ==================================
                Route::resourceWithDeleteSelected('VendorWayService', App\Http\Controllers\Vendor\WaySerivceController::class);
                #============================ room ====================================
                Route::resourceWithDeleteSelected('rooms', RoomController::class);
                Route::get('room/recommend', [RoomController::class, 'recommend'])->name('room.recommend');
                Route::get('offer_packages', [OfferPackageController::class, 'index'])->name('offer_packages.index');

                Route::post('offer_packages/subcribe', [OfferPackageController::class, 'subscribe'])->name('offer_packages.subscribe');
                #============================ logout ====================================
                Route::get('logout', [AuthController::class, 'logout'])->name('vendor.logout');
            });
        });
        #=======================================================================
        #============================ ROOT =====================================
        #=======================================================================
        Route::get('/clear', function () {

            Artisan::call('cache:clear');
            Artisan::call('key:generate');
            Artisan::call('config:clear');
            Artisan::call('optimize:clear');
            return response()->json(['status' => 'success', 'code' => 1000000000]);
        });
    }
);
Route::get('suitcaseTravelSchedule', [SuitcaseController::class, 'suitcaseTravelSchedule'])->name('suitcaseTravelSchedule');
