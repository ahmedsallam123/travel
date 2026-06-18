<?php

namespace App\Enums;



enum PermissionEnums: string
{

    case ADMIN_MANAGEMENT = 'admin';
    case OFFER = 'offer';
    case BUS = 'bus';
    case CITY = 'city';
    case BUS_RESERVATION = 'bus_reservation';
    case COMPANY = 'company';
    case COUNTRY = 'country';
    case COUPON = 'coupon';
    case FACILITY = 'facility';
    case FAV = 'fav';
    case LODGE = 'lodge';
    case MODEL_FACILITY = 'model_facility';
    case ORGANIZATION = 'organization';
    case ORGANIZATION_RESERVATION = 'organization_reservation';
    case ORGANIZATION_HOURS = 'organization_hours';
    case PAYMENT_METHOD = 'payment_method';
    case PLACE = 'place';
    case PACKAGE = 'package';
    case VENDOR_OFFER_PACKAGE = 'Vendor_Offer_Package';

    case RATE_DETAILS = 'rate_details';
    case RATE = 'rate';
    case OTHER_APP = 'other_app';
    case ROLE = 'role';
    case SECURITY_SETTING = "security_setting";

    case RESTAURANT_CATEGORY = 'restaurant_category';
    case RESTAURANT_HOURS = 'restaurant_hours';
    case RESTAURANT_MENU_CATEGORY = 'restaurant_menu_category';
    case RESTAURANT_MENU = 'restaurant_menu';
    case RESTAURANT_RESERVATION_DETAILS = 'restaurant_reservation_details';
    case RESTAURANT_RESERVATION = 'restaurant_reservation';
    case RESTAURANT = 'restaurant';
    case ROOM_RESERVATION_DETAILS = 'room_reservation_details';
    case ROOM_RESERVATION = 'room_reservation';
    case WAY_SERVICE = 'way_service';
    case WAY_SERVICE_CATEGORY = 'way_service_category';

    case WAY = 'way';
    case VENDOR = 'vendor';
    case MODULE = 'module';
    case BUS_MODULE = 'bus_model';
    case CAR_MODULE = 'car_model';
    case CAR_RESERVATION = 'car_reservations';
    case USER = 'user';
    case SUB_SERVICE = 'sub_service';
    case CONTACT_US = 'contact_us';
    case SERVICE = 'service';
    case SUITCASE = 'suitcase';
    case WITHDRAW_POINT = 'withdraw_point';
    case SETTING = 'setting';




    public function label(): string
    {
        return trns($this->value);
    }


    public function permissions(): array
    {
        return [
            "create_" . $this->value,
            "update_" . $this->value,
            "read_" . $this->value,
            "delete_" . $this->value,
        ];
    }
}
