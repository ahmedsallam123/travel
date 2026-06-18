<?php

use App\Http\Controllers\Api\{
    AuthController,
    EntertainmentController,
    HomeController,
    InGeneralController,
    OtherController,
    ResidenceController,
    RestaurantController,
    SuitcaseController,
    TransportationController,
};
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/



Route::group(['middleware' => ['lang', 'optional.auth'], 'prefix' => 'v1'], function () {

    // Authentication routes // i know it may be out side middleware optional.auth but  it optional  😁
    Route::post('login/google', [AuthController::class, 'loginWithGoogle']);
    Route::post('login/apple', [AuthController::class, 'loginWithApple']);

    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
    Route::post('forgetPassword', [AuthController::class, 'forgetPassword']);
    Route::post('checkOtp', [AuthController::class, 'checkOtp']);
    Route::post('resetPassword', [AuthController::class, 'resetPassword']);
    Route::post('validateOtp', [AuthController::class, 'validateOtp']);

    // Home routes
    Route::get('home', [HomeController::class, 'home']);
    Route::get('getCities', [HomeController::class, 'getCities']);
    Route::get('getCountries', [HomeController::class, 'getCountries']);
    Route::get('homeFilter', [HomeController::class, 'homeFilter']);
    Route::get('get-suitcases', [HomeController::class, 'getSuitcases']);
    Route::get('get-suitcases-details/{id}', [HomeController::class, 'getSuitcasesDetails']);

    // Residence routes
    Route::get('getPlaces', [ResidenceController::class, 'getPlaces']);
    Route::get('getLodgeDetail', [ResidenceController::class, 'getLodgeDetail']);
    Route::get('getFacilities', [ResidenceController::class, 'getFacilities']);
    Route::get('getLodgesRooms', [ResidenceController::class, 'getLodgesRooms']);
    Route::get('getLodges', [ResidenceController::class, 'getLodges']);
    Route::get('checkDuplicateRecommendedRooms', [ResidenceController::class, 'checkDuplicateRecommendedRooms']);

    // transportation routes
    Route::get('getCompanies', [TransportationController::class, 'getCompanies']);
    Route::get('getCompanyStation', [TransportationController::class, 'getCompanyStation']);
    Route::get('getAvailableBuses', [TransportationController::class, 'getAvailableBuses']);
    Route::get('getAvailableChairs', [TransportationController::class, 'getAvailableChairs']);

    // restaurant routes
    Route::get('getCategoryRestaurants', [RestaurantController::class, 'getCategoryRestaurants']);
    Route::get('getRestaurants', [RestaurantController::class, 'getRestaurants']);
    Route::get('getRestaurantDetails/{id}', [RestaurantController::class, 'getRestaurantDetails']);
    Route::get('getMenuCategoryRestaurants', [RestaurantController::class, 'getMenuCategoryRestaurants']);
    Route::get('getRestaurantMenu', [RestaurantController::class, 'getRestaurantMenu']);

    // Entertainment routes
    Route::get('getWays', [EntertainmentController::class, 'getWays']);
    Route::get('getOrganizations', [EntertainmentController::class, 'getOrganizations']);
    Route::get('getOrganizationDetails/{id}', [EntertainmentController::class, 'getOrganizationDetails']);
    Route::get('get-way-service-category', [EntertainmentController::class, "getWayServiceCategory"]);
    Route::get('getWayService', [EntertainmentController::class, 'getWayService']);

    //others
    Route::get('getServices', [OtherController::class, 'getServices']);
    Route::get('getSubServices', [OtherController::class, 'getSubServices']);
    Route::get('getSubServicesDetails/{id}', [OtherController::class, 'getSubServicesDetails']);

    //contact-us
    Route::post('contact-us', [OtherController::class, 'contactUs']);
    //about-us
    Route::get('get-settings', [InGeneralController::class, 'getSettings']);


    // change-lang
    Route::post('change-lang', [InGeneralController::class, 'changeLang']);

    // get payment methods
    Route::get('get-payment-methods', [InGeneralController::class, 'getPaymentMethods']);
});

Route::group(['middleware' => ['lang', 'jwt'], 'prefix' => 'v1'], function () {

    // Authenticated user routes
    Route::post('checkLoyaltyPoints', [AuthController::class, 'checkLoyaltyPoints']);
    Route::get('userDate', [AuthController::class, 'userDate']);
    Route::post('updateProfile', [AuthController::class, 'updateProfile']);
    Route::post('updatePassword', [AuthController::class, 'updatePassword']);
    Route::post('delete-account', [AuthController::class, 'deleteAccount']);


    // in general routes
    Route::get('getMyReservation', [InGeneralController::class, 'getMyReservation']);
    Route::get('getMyReservationDetails', [InGeneralController::class, 'getMyReservationDetails']);
    Route::post('addOrDeleteToFav', [InGeneralController::class, 'addOrDeleteToFav']);
    Route::get('getMyFavs', [InGeneralController::class, 'getMyFavs']);
    Route::post('cancelReservation', [InGeneralController::class, 'cancelReservation']);
    Route::post('AddRate', [InGeneralController::class, 'AddRate']);
    Route::get('getMyPointHistory', [InGeneralController::class, 'getMyPointHistory']);
    Route::post('add-whitelist-points', [InGeneralController::class, 'addWhitelistPoints']);


    Route::post('continueToPayUsingPoints', [InGeneralController::class, 'continueToPayUsingPoints']);

    //notifications
    Route::get('get-notifications', [InGeneralController::class, 'getNotifications']);
    Route::post('seen-notification', [InGeneralController::class, 'seenNotification']);

    // residence Reservation routes
    Route::post('addRoomReservation', [ResidenceController::class, 'addRoomReservation']);
    Route::post('checkCoupon', [ResidenceController::class, 'checkCoupon']);
    Route::post('continueToPay', [ResidenceController::class, 'continueToPay']);
    Route::post('checkPayment', [ResidenceController::class, 'checkPayment']);

    //transportation Reservation routes
    Route::post('addBusReservation', [TransportationController::class, 'addBusReservation']);
    Route::post('checkTransportationCoupon', [TransportationController::class, 'checkTransportationCoupon']);
    Route::post('continueToPayTransportation', [TransportationController::class, 'continueToPayTransportation']);
    Route::post('checkPaymentTransportation', [TransportationController::class, 'checkPaymentTransportation']);


    // restaurant routes
    Route::post('addRestaurantReservation', [RestaurantController::class, 'addRestaurantReservation']);
    Route::post('checkRestaurantCoupon', [RestaurantController::class, 'checkCoupon']);
    Route::post('continueToPayRestaurant', [RestaurantController::class, 'continueToPayRestaurant']);
    Route::post('checkPaymentRestaurant', [RestaurantController::class, 'checkPaymentRestaurant']);

    // Entertainment routes
    Route::post('addEntertainmentReservation', [EntertainmentController::class, 'addEntertainmentReservation']);
    Route::post('checkEntertainmentCoupon', [EntertainmentController::class, 'checkCoupon']);
    Route::post('continueToPayEntertainment', [EntertainmentController::class, 'continueToPayEntertainment']);
    Route::post('checkPaymentEntertainment', [EntertainmentController::class, 'checkPaymentEntertainment']);
    Route::get('getWayCategory', [EntertainmentController::class, "getCategories"]);
    Route::get('getWayService', [EntertainmentController::class, 'getWayService']);

    //suitcase routes
    Route::post('add-suitcase-reservation', [SuitcaseController::class, 'addSuitcaseReservation']);
    Route::post('check-suitcase-coupon', [SuitcaseController::class, 'checkCoupon']);
    Route::post('continue-to-pay-suitcase', [SuitcaseController::class, 'continueToPaySuitcase']);
    Route::post('check-suitcase-payment-status', [SuitcaseController::class, 'checkPaymentSuitcase']);


    // Logout route
    Route::post('logout', [AuthController::class, 'logout']);
});
