<?php

namespace App\Services_v2\vendor;

use App\Http\Controllers_v2\Controller;
use App\Models\Bus;
use App\Models\BusReservation;
use App\Models\BusTime;
use App\Models\Company;
use App\Models\Lodge;
use App\Models\Organization;
use App\Models\OrganizationReservation;
use App\Models\Restaurant;
use App\Models\RestaurantMenu;
use App\Models\RestaurantReservation;
use App\Models\Room;
use App\Models\RoomReservation;
use App\Models\RoomReservationDetail;
use App\Models\VendorModule;
use App\Services_v2\Admin\WayService;
use App\Services_v2\BaseService;

class HomeService extends Controller
{
    public function __construct(
        protected VendorModule $vendorModule,
//        lodge
        protected Lodge $lodge,
        protected Room $room,
        protected RoomReservationDetail $roomReservationDetail,
        protected RoomReservation $roomReservation,
//        company
        protected Company  $company,
        protected Bus $bus,
        protected BusTime $busTime,
        protected BusReservation $busReservation,
//        restaurant
        protected Restaurant $restaurant,
        protected RestaurantMenu $restaurantMenu,
        protected RestaurantReservation $restaurantReservation,
//        organization
        protected Organization $organization,
        protected \App\Models\WayService $wayService,
        protected OrganizationReservation $organizationReservation,
    )
    {}
    public function index(){


        $vendor_id = auth("vendor")->id();


        $vendor_models = $this->vendorModule->where('vendor_id', $vendor_id)->pluck("module_id");
//        lodge ////////////////////////////////////////////////////////////////// 1

        if ($vendor_models->contains(1)) {
            $lodge = $this->lodge->where("vendor_id" , $vendor_id)->count();

            $roomsCount = $this->room->whereHas('lodge', function ($query) use ($vendor_id) {
                $query->where('vendor_id', $vendor_id);
            })->count();

            $roomsIds = $this->room->whereHas('lodge', function ($query) use ($vendor_id) {
                $query->where('vendor_id', $vendor_id);
            })->pluck("id")->toArray();

            $RoomReservationId = $this->roomReservationDetail
                ->whereIn("room_id", $roomsIds)
                ->get()
                ->pluck("room_reservation_id")
                ->toArray();


            $completedRoomReservation = $RoomReservationId?$this->roomReservation->whereIn("id" , $RoomReservationId)->where("process" , 2)->count(): 0;

            $inCompletedRoomReservation =$RoomReservationId? $this->roomReservation->whereIn("id" , $RoomReservationId)->where("process","!=" , 2)->count(): 0;

        }else{
            $lodge = 0;
            $roomsCount = 0 ;
            $roomsIds = [];
            $RoomReservationId = 0;
            $completedRoomReservation = 0;
            $inCompletedRoomReservation = 0;
        }

//        company ////////////////////////////////////////////////////////////////// 2

        if ($vendor_models->contains(2)) {
            $company = $this->company->where("vendor_id" , $vendor_id)->count();

            $busCount = $this->bus->whereHas("company" , function($query) use ($vendor_id) {
                $query->where('company_id', $vendor_id);
            })->count();

            $busIds = $this->bus->whereHas('company', function ($query) use ($vendor_id) {
                $query->where('vendor_id', $vendor_id);
            })->pluck("id")->toArray();

            $busTimeId = $this->busTime
                ->whereIn("bus_id", $roomsIds)
                ->get()
                ->pluck("id")
                ->toArray();
            $completedBusReservation =$busTimeId? $this->busReservation->whereIn("id" , $busTimeId)->where("process" , 2)->count(): 0;

            $inCompletedBusReservation =$busTimeId? $this->roomReservation->whereIn("id" , $RoomReservationId)->where("process","!=" , 2)->count(): 0;

        }else{
            $company = 0;
            $busCount = 0;
            $busIds = [];
            $busTimeId = 0;
            $completedBusReservation = 0;
            $inCompletedBusReservation = 0;
        }
//        restaurant ///////////////////////////////////////////////////////////////// 3

       if ($vendor_models->contains(3)) {
           $restaurant = $this->restaurant->where("vendor_id" , $vendor_id)->count();
           $restaurantMenuCount = $this->restaurantMenu->whereHas("restaurant" , function($query) use ($vendor_id){
               $query->where("vendor_id", $vendor_id);
           })->count();

           $completedRestaurantReservation = $this->restaurantReservation->where("process" , 2)->whereHas("restaurant" , function($query) use ($vendor_id){
               $query->where("vendor_id", $vendor_id);
           })->count();

           $inCompletedRestaurantReservation = $this->restaurantReservation->where("process" ,"!=", 2)->whereHas("restaurant" , function($query) use ($vendor_id){
               $query->where("vendor_id", $vendor_id);
           })->count();
       }else{
           $restaurant = 0;
           $restaurantMenuCount = 0;
           $completedRestaurantReservation = 0;
           $inCompletedRestaurantReservation = 0;
       }


//        organization ////////////////////////////////////////////////////////////////////// 4
        if ($vendor_models->contains(4)) {
            $organization = $this->organization->where("vendor_id" , $vendor_id)->count();

            $wayServiceCount = $this->wayService->whereHas("organization" , function($query) use ($vendor_id){
                $query->where("vendor_id", $vendor_id);
            })->count();

            $completedOrganizationReservation = $this->organizationReservation->where("process" , 2)->whereHas("wayService" , function($query) use ($vendor_id){
                $query->whereHas("organization" , function($query) use ($vendor_id){
                    $query->where("vendor_id", $vendor_id);
                });
            })->count();

            $inCompletedOrganizationReservation = $this->organizationReservation->where("process", "!=" , 2)->whereHas("wayService" , function($query) use ($vendor_id){
                $query->whereHas("organization" , function($query) use ($vendor_id){
                    $query->where("vendor_id", $vendor_id);
                });
            })->count();

        }else{
            $organization = 0;
            $wayServiceCount = 0;
            $completedOrganizationReservation = 0;
            $inCompletedOrganizationReservation = 0;
        }





        return view('vendor/index' , [
//            lodge////////////////////////////////////////////////////////////////
            'lodge' => $lodge,
            "rooms" => $roomsCount,
            "completedRoomReservation" => $completedRoomReservation,
            "inCompletedRoomReservation" => $inCompletedRoomReservation,
//            company//////////////////////////////////////////////////////////////
            'company' => $company,
            'busCount' => $busCount,
            "completedBusReservation" => $completedBusReservation,
            "inCompletedBusReservation" => $inCompletedBusReservation,
//            restaurant////////////////////////////////////////////////////////////
            'restaurant' => $restaurant,
            'restaurantMenuCount' => $restaurantMenuCount,
            "completedRestaurantReservation" => $completedRestaurantReservation,
            "inCompletedRestaurantReservation" => $inCompletedRestaurantReservation,
//            organization //////////////////////////////////////////////////////////
            'organization' => $organization,
            'wayServiceCount' => $wayServiceCount,
            'completedOrganizationReservation' => $completedOrganizationReservation,
            'inCompletedOrganizationReservation' => $inCompletedOrganizationReservation,


        ]);

    }

}
