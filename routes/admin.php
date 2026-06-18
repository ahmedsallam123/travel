<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\OrganizationReservationController;
use App\Http\Controllers\Admin\PaymentMethodController;
use App\Http\Controllers\Admin\RestaurantCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubServiceController;
use App\Http\Controllers\Admin\SuitcaseController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VendorController;
use App\Http\Controllers\Admin\LodgeController;
use App\Http\Controllers\Admin\PlaceController;
use App\Http\Controllers\Admin\WayServiceCategoryController;
use App\Http\Controllers\Admin\WithdrawPointController;
use App\Http\Controllers\Vendor\BusModelController;
use App\Http\Controllers\Admin\CarModelController;
use App\Http\Controllers\Admin\CarReservationController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\HomeController as AdminHomeController;
use App\Http\Controllers\Admin\OrganizationController;
use App\Http\Controllers\Admin\OtherAppController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\RestaurantController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\VendorOfferPackageController;
use App\Http\Controllers\Admin\WayController;
use App\Http\Controllers\Admin\WayServiceController;
use App\Http\Controllers\Vendor\HomeController;
use Google\Service\Directory\Role;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;

//test
/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "admin" middleware group. Now create something great!
|
*/

Route::get('/.well-known/assetlinks.json', function () {
    $path = public_path('.well-known/assetlinks.json');

    if (!File::exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'application/json',
    ]);
});

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {

        Route::get('/', [AuthController::class, 'index']);
        Route::group(['prefix' => 'admin'], function () {
            Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
            Route::POST('login', [AuthController::class, 'login'])->name('admin.login');
            Route::post('/admin/2fa/verify', [AuthController::class, 'verify2fa'])->name('admin.2fa.verify');

            Route::get('showForgetPassword', [AuthController::class, 'showForgetPassword'])->name('admin.showForgetPassword');
            Route::POST('ForgetPassword', [AuthController::class, 'ForgetPassword'])->name('admin.forgetPassword');
            Route::POST('ForgetPasswordOtp', [AuthController::class, 'ForgetPassword'])->name('admin.forgetPassword');
            Route::Post('adminEnterOtp', [AuthController::class, 'EnterOtp'])->name('admin.enterOtp');
            Route::post('adminVerifyOtp', [AuthController::class, 'verifyOtp'])->name('admin.verifyOtp');
            Route::post("adminUpdatePass", [AuthController::class, 'UpdatePassword'])->name("updateAdminPass");

            Route::group(['middleware' => 'auth:admin'], function () {
                Route::get('/', [AdminHomeController::class, "index"])->name('adminHome');

                #============================ User ====================================
                Route::resourceWithDeleteSelected('users', UserController::class, [
                    'middleware' => ['checkpermission:read_user']
                ]);


                #============================ vendors ====================================
                Route::get('/vendors/details/{vendor}', [VendorController::class, 'show'])
                    ->name('vendors.details')
                    ->middleware(["checkpermission" => "read_vendor"]);
                Route::resourceWithDeleteSelected('vendors', VendorController::class, [
                    'middleware' => ['checkpermission:read_vendor']
                ]);


                #============================ places ====================================
                Route::resourceWithDeleteSelected('places', PlaceController::class, [
                    'middleware' => ['checkpermission:read_place']
                ]);


                #============================ restaurantCategory ====================================
                Route::resourceWithDeleteSelected('restaurantCategory', RestaurantCategoryController::class, [
                    'middleware' => ['checkpermission:read_restaurant_category']
                ]);


                #============================ restaurant ====================================
                Route::resourceWithDeleteSelected('restaurant', RestaurantController::class, [
                    'middleware' => ['checkpermission:read_restaurant']
                ]);


                #============================ RoomReservation ====================================
                Route::resourceWithDeleteSelected('RoomReservation', \App\Http\Controllers\Admin\RoomReservationController::class, [
                    'middleware' => ['checkpermission:read_room_reservation']
                ]);


                #============================ BussReservation ====================================
                Route::resourceWithDeleteSelected('BussReservation', \App\Http\Controllers\Admin\BusReservtionController::class, [
                    'middleware' => ['checkpermission:read_bus_reservation']
                ]);


                #============================ RestaurantReservation ====================================
                Route::resourceWithDeleteSelected('RestaurantReservation', \App\Http\Controllers\Admin\RestaurantReservationController::class, [
                    'middleware' => ['checkpermission:read_restaurant_reservation']
                ]);
            

                #============================ Admin ====================================
                Route::resourceWithDeleteSelected('admins', AdminController::class, [
                    'middleware' => ['checkpermission:read_admin']
                ]);


                Route::get('admins.editProfile', [AdminController::class, "editProfile"])->name("admins.editProfile");
                Route::post('admins/updateAdminProfile', [AdminController::class, 'updateProfile'])->name("admins.updateAdminProfile");


                #============================ contact us ==================================
                Route::resourceWithDeleteSelected('contactUs', ContactUsController::class, [
                    'middleware' => ['checkpermission:read_contact_us']
                ]);
                Route::post('/contacts/approve', [ContactUsController::class, 'approvedContact'])->name('approvedContact');
                Route::post('/contacts/refuse', [ContactUsController::class, 'refusedContact'])->name('refusedContact');


                #============================ countries ==================================
                Route::resourceWithDeleteSelected('countries', CountryController::class, [
                    'middleware' => ['checkpermission:read_country']
                ]);


                #============================ cities ==================================
                Route::resourceWithDeleteSelected('cities', CityController::class, [
                    'middleware' => ['checkpermission:read_city']
                ]);


                #============================ Modules ==================================
                Route::resourceWithDeleteSelected('modules', ModuleController::class, [
                    'middleware' => ['checkpermission:read_module']
                ]);


                #============================ facilities ==================================
                Route::resourceWithDeleteSelected('facilities', FacilityController::class, [
                    'middleware' => ['checkpermission:read_facility']
                ]);


                #============================ companies ==================================
                Route::resourceWithDeleteSelected('companies', CompanyController::class, [
                    'middleware' => ['checkpermission:read_company']
                ]);


                #============================ Package ==================================
                //test
                Route::resourceWithDeleteSelected('Package', PackageController::class);


                #============================ VendorOfferPackage ==================================
                Route::resourceWithDeleteSelected('VendorOfferPackage', VendorOfferPackageController::class);


                #============================ VendorOfferPackage ==================================
                Route::get('changeStatusPackage', [VendorOfferPackageController::class, 'changeStatusPackage'])->name('changeStatusPackage');


                #============================ services ====================================
                Route::resourceWithDeleteSelected('services', ServiceController::class, [
                    'middleware' => ['checkpermission:read_service']
                ]);


                #============================ sub_services ====================================
                Route::resourceWithDeleteSelected('sub_services', SubServiceController::class, [
                    'middleware' => ['checkpermission:read_sub_service']
                ]);


                #============================ bus models ==================================
                Route::resourceWithDeleteSelected('bus_models', BusModelController::class, [
                    'middleware' => ['checkpermission:read_bus_model']
                ]);

                #============================ car models ==================================
                Route::resourceWithDeleteSelected('car_models', CarModelController::class, [
                    'middleware' => ['checkpermission:read_car_model']
                ]);

                Route::resourceWithDeleteSelected('car_reservations', CarReservationController::class, [
                    'middleware' => ['checkpermission:read_car_reservation']
                ]);


                #============================ restaurant_category ==================================
                Route::resourceWithDeleteSelected('restaurant_category', RestaurantCategoryController::class, [
                    'middleware' => ['checkpermission:read_resturant_category']
                ]);

                Route::resourceWithDeleteSelected('restaurant', RestaurantController::class, [
                    'middleware' => ['checkpermission:read_restaurant']
                ]);


                #============================ ways ==================================
                Route::resourceWithDeleteSelected('ways', WayController::class, [
                    'middleware' => ['checkpermission:read_way']
                ]);

                
                #============================ WaySerivceCategory ==================================
                Route::resourceWithDeleteSelected('WaySerivceCategory', WayServiceCategoryController::class, [
                    'middleware' => ['checkpermission:read_way_service_category']
                ]);


                #============================ wayService ==================================
                Route::resourceWithDeleteSelected('wayService', WayServiceController::class, [
                    'middleware' => ['checkpermission:read_way_service']
                ]);


                #============================ Organization ====================================
                Route::resourceWithDeleteSelected('Organization', OrganizationController::class, [
                    'middleware' => ['checkpermission:read_organization']
                ]);


                Route::resourceWithDeleteSelected('organization_reservations', OrganizationReservationController::class, [
                    'middleware' => ['checkpermission:read_organization_reservation']
                ]);


                #============================ offers ====================================
                Route::resourceWithDeleteSelected('offers', OfferController::class);


                #============================ lodges ====================================
                Route::resourceWithDeleteSelected('lodges', LodgeController::class, [
                    'middleware' => ['checkpermission:read_lodge']
                ]);


                #============================ suitcases ====================================
                Route::resourceWithDeleteSelected('suitcasesAdmin', SuitcaseController::class, [
                    'middleware' => ['checkpermission:read_suitcase']
                ]);
                Route::post('suitcaseAccept', [SuitcaseController::class, 'suitcaseAccept'])->name('suitcaseAccept');
                Route::post('suitcaseReject', [SuitcaseController::class, 'suitcaseReject'])->name('suitcaseReject');
                Route::get('suitcaseTravelSchedule', [SuitcaseController::class, 'suitcaseTravelSchedule'])->name('suitcaseTravelSchedule');


                #============================ Coupons ====================================
                Route::resourceWithDeleteSelected('coupons', CouponController::class, [
                    'middleware' => ['checkpermission:read_coupon']
                ]);


                #============================ payment methods ====================================
                Route::resourceWithDeleteSelected('payment_methods', PaymentMethodController::class, [
                    'middleware' => ['checkpermission:read_payment_method']
                ]);


                #============================ withdraw points ====================================
                Route::resourceWithDeleteSelected('withdraw_points', WithdrawPointController::class, [
                    'middleware' => ['checkpermission:read_withdraw_point']
                ]);


                Route::post('/withdraw/approve', [WithdrawPointController::class, 'approvedWithdraw'])->name('approvedWithdraw');
                Route::post('/withdraw/refuse', [WithdrawPointController::class, 'refusedWithdraw'])->name('refusedWithdraw');


                #============================ OtherApps ====================================
                Route::resourceWithDeleteSelected('OtherApps', OtherAppController::class, [
                    'middleware' => ['checkpermission:read_other_app']
                ]);


                #============================ Role & Permission ====================================
                Route::resourceWithDeleteSelected('Role', RoleController::class, [
                    'middleware' => ['checkpermission:read_role']
                ]);


                #============================ Setting ==================================
                Route::get('setting', [SettingController::class, 'index'])->name('settingIndex')->middleware("checkpermission:read_setting");
                Route::POST('setting/store', [SettingController::class, 'store'])->name('setting.store')->middleware("checkpermission:create_setting");
                Route::POST('setting/update/{id}/', [SettingController::class, 'update'])->name('settingUpdate')->middleware("checkpermission:update_setting");
                Route::get('secure_settings', [SettingController::class, 'secure_settings'])->name('adminSecure_settings.index');
                Route::post('secure/update', [SettingController::class, 'secure_update'])->name('adminSecure_settings.update');
                Route::post('secure/disable', [SettingController::class, 'secure_disable'])->name('adminSecure_settings.disable');
                Route::get('my_profile', [AdminController::class, 'myProfile'])->name('myProfile')
                        ->middleware('checkpermission:read_admin');
                Route::get('logout', [AuthController::class, 'logout'])->name('admin.logout');
                Route::resourceWithDeleteSelected('way_service_categories', WayServiceCategoryController::class);
            });

        });
        #=======================================================================
        #============================ ROOT =====================================
        Route::post('/admin/clear-cache', [AdminHomeController::class, 'clearCache'])->name('admin.clear_cache');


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

Route::resourceWithDeleteSelected('packages', PackageController::class);
Route::resourceWithDeleteSelected('vendor_offer_packages', VendorOfferPackageController::class);
Route::resourceWithDeleteSelected('other_apps', OtherAppController::class);
// Route::get('ramytest_rrrrrrrrrrrrrrrrrrrrrr', [\App\Http\Controllers\Admin\VendorOfferPackageController::class, 'changeStatusPackage'])->name('changeStatusPackage');
