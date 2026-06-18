<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="side-header">
        <a class="header-brand1" href="{{ route('adminHome') }}">
            <img src="{{ isset($setting) ? getFile($setting->where('guard_name', 'admin')->where('key', '=', 'logo')->first()?->value) : '' }}"
                class="header-brand-img" alt="logo">
        </a>
        <!-- LOGO -->
    </div>
    <ul class="side-menu">

        <li>
            <h3>{{ trns('elements') }}</h3>
        </li>
        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'adminHome' ? 'active' : '' }}"
                href="{{ route('adminHome') }}">
                <i class="fa fa-home side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('home') }}</span>
            </a>
        </li>

        @canany(['read_admin', 'read_user', 'read_vendor'])
            <!-- Main users Mgt Section -->
            <li class="slide {{ arrRouteActive(['users.index', 'admins.index', 'vendors.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['users.index', 'admins.index', 'vendors.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fa fa-users side-menu__icon"></i> <!-- Users Icon -->
                    <span class="side-menu__label">{{ trns('users Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">
                    @can('read_admin')
                        <!-- admins -->
                        <li class="{{ routeActive('admins.index') }}">
                            <a class="slide-item {{ routeActive('admins.index') }}" href="{{ route('admins.index') }}">
                                <i class="fa fa-user-shield side-menu__icon"></i> <!-- Admins Icon -->
                                {{ trns('admins') }}
                            </a>
                        </li>
                        <!-- admins -->
                    @endcan
                    @can('read_vendor')
                        <!-- vendors -->
                        <li class="{{ routeActive('vendors.index') }}">
                            <a class="slide-item {{ routeActive('vendors.index') }}" href="{{ route('vendors.index') }}">
                                <i class="fa fa-briefcase side-menu__icon"></i> <!-- Vendor Icon Alternative -->
                                {{ trns('vendors') }}
                            </a>
                        </li>
                        <!-- vendors -->
                    @endcan
                    @can('read_user')
                        <!-- Users -->
                        <li class="{{ routeActive('users.index') }}">
                            <a class="slide-item {{ routeActive(routeName: 'users.index') }}"
                                href="{{ route('users.index') }}">
                                <i class="fa fa-handshake side-menu__icon"></i> <!-- Clients Icon -->
                                {{ trns('clients') }}
                            </a>
                        </li>
                        <!-- Users -->
                    @endcan
                </ul>
            </li>
            <!-- Main users Mgt Section -->
        @endcan


        @canany(['read_offer', 'read_coupon', 'read_suitcase'])
            <!-- Main offers Mgt Section -->
            <li class="slide {{ arrRouteActive(['offers.index', 'coupons.index', 'suitcasesAdmin.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['offers.index', 'coupons.index', 'suitcasesAdmin.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fa fa-cogs side-menu__icon"></i> <!-- Offers Mgt Icon -->
                    <span class="side-menu__label">{{ trns('offers Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">


                    @can('read_offer')
                        <!-- offers -->
                        <li class="{{ routeActive('offers.index') }}">
                            <a class="slide-item {{ routeActive('offers.index') }}" href="{{ route('offers.index') }}">
                                <i class="fa fa-tags side-menu__icon"></i> <!-- Offers Icon -->
                                {{ trns('offers') }}
                            </a>
                        </li>
                        <!-- offers -->
                    @endcan


                    @can('read_suitcase')
                        <li class="{{ routeActive('suitcasesAdmin.index') }}">
                            <a class="slide-item  {{ Route::currentRouteName() == 'suitcasesAdmin.index' ? 'active' : '' }}"
                                href="{{ route('suitcasesAdmin.index') }}">
                                <i class="fa fa-suitcase side-menu__icon"></i> <!-- Suitcases Icon -->
                                <span class="side-menu__label">{{ trns('suitcases') }}</span>
                            </a>
                        </li>
                    @endcan
                    @can('read_coupon')
                        <!-- coupons -->
                        <li class="{{ routeActive('coupons.index') }}">
                            <a class="slide-item {{ routeActive('coupons.index') }}" href="{{ route('coupons.index') }}">
                                <i class="fa fa-gift side-menu__icon"></i> <!-- Coupons Icon -->
                                {{ trns('coupons') }}
                            </a>
                        </li>
                        <!-- coupons -->
                    @endcan
                </ul>
            </li>
            <!-- Main users Mgt Section -->
        @endcan

        @canany(['read_country', 'read_city'])
            <!-- Main locations Mgt Section -->
            <li class="slide {{ arrRouteActive(['countries.index', 'cities.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['countries.index', 'cities.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-map-marker-alt side-menu__icon"></i> <!-- Location Icon -->
                    <span class="side-menu__label">{{ trns('location Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>

                @can('read_country')
                    <ul class="slide-menu">
                        <!-- countries -->
                        <li class="{{ routeActive('countries.index') }}">
                            <a class="slide-item {{ routeActive('countries.index') }}" href="{{ route('countries.index') }}">
                                <i class="fa fa-globe side-menu__icon"></i> <!-- Country Icon -->
                                {{ trns('country') }}
                            </a>
                        </li>
                        <!-- countries -->
                    </ul>
                @endcan
                @can('read_city')
                    <ul class="slide-menu">
                        <!-- cities -->
                        <li class="{{ routeActive('cities.index') }}">
                            <a class="slide-item {{ routeActive('cities.index') }}" href="{{ route('cities.index') }}">
                                <i class="fa fa-building side-menu__icon"></i> <!-- City Icon -->
                                {{ trns('city') }}
                            </a>
                        </li>
                        <!-- cities -->
                    </ul>
                @endcan
            </li>
            <!-- Main locations Mgt Section -->
        @endcan

        @canany(['read_payment_method', 'read_withdraw_point'])
            <!-- Main locations Mgt Section -->
            <li class="slide {{ arrRouteActive(['payment_methods.index', 'withdraw_points.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['payment_methods.index', 'withdraw_points.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-credit-card side-menu__icon"></i> <!-- Payment Icon -->
                    <span class="side-menu__label">{{ trns('payment Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                @can('read_payment_method')
                    <ul class="slide-menu">
                        <!-- countries -->
                        <li class="{{ routeActive('payment_methods.index') }}">
                            <a class="slide-item {{ routeActive('payment_methods.index') }}"
                                href="{{ route('payment_methods.index') }}">
                                <i class="fas fa-wallet side-menu__icon"></i> <!-- Payment Methods Icon -->
                                {{ trns('payment_methods') }}
                            </a>
                        </li>
                        <!-- countries -->
                    </ul>
                @endcan
                @can('read_withdraw_point')
                    <ul class="slide-menu">
                        <!-- cities -->
                        <li class="{{ routeActive('withdraw_points.index') }}">
                            <a class="slide-item {{ routeActive('withdraw_points.index') }}"
                                href="{{ route('withdraw_points.index') }}">
                                <i class="fas fa-hand-holding-usd side-menu__icon"></i> <!-- Withdraw Points Icon -->
                                {{ trns('withdraw_points') }}
                            </a>
                        </li>
                        <!-- cities -->
                    </ul>
                @endcan
            </li>
            <!-- Main locations Mgt Section -->
        @endcan


        @canany(['read_place', 'read_facility', 'read_lodge', 'read_room_reservation'])

            <!-- Main residence Mgt Section -->
            <li
                class="slide {{ arrRouteActive(['places.index', 'facilities.index', 'lodges.index', 'RoomReservation.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['places.index', 'facilities.index', 'lodges.index', 'RoomReservation.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="side-menu__icon fas fa-hotel"></i> <!-- Residence Icon -->
                    <span class="side-menu__label">{{ trns('residence Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">
                    @can('read_place')
                        <!-- places -->
                        <li class="{{ routeActive('places.index') }}">
                            <a class="slide-item {{ routeActive('places.index', 'active') }}"
                                href="{{ route('places.index') }}">
                                <i class="side-menu__icon fas fa-map-marker-alt"></i> <!-- Places Icon -->
                                {{ trns('places') }}
                            </a>
                        </li>
                    @endcan
                    @can('read_facility')
                        <!-- places -->
                        <li class="{{ routeActive('facilities.index') }}">
                            <a class="slide-item {{ routeActive('facilities.index', 'active') }}"
                                href="{{ route('facilities.index') }}">
                                <i class="side-menu__icon fas fa-building"></i> <!-- Facilities Icon -->
                                {{ trns('facilities') }}
                            </a>
                        </li>
                    @endcan
                    @can('read_lodge')
                        <li class="{{ routeActive('lodges.index') }}">
                            <a class="slide-item {{ routeActive('lodges.index', 'active') }}"
                                href="{{ route('lodges.index') }}">
                                <i class="side-menu__icon fas fa-hotel"></i> <!-- Lodges Icon -->
                                {{ trns('lodges') }}
                            </a>
                        </li>
                    @endcan
                    @can('read_room_reservation')
                        <li class="{{ routeActive('RoomReservation.index') }}">
                            <a class="slide-item {{ routeActive('RoomReservation.index', 'active') }}"
                                href="{{ route('RoomReservation.index') }}">
                                <i class="side-menu__icon fas fa-calendar-check"></i> <!-- Better icon for Room Reservation -->
                                {{ trns('Reservation') }}
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
            <!-- Main users Mgt Section -->
        @endcan

        @canany(['read_package', 'Vendor_Offer_Package'])

            <!-- Package Management Section -->
            <li class="slide {{ arrRouteActive(['Package.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['Package.index'], 'active') }}" data-toggle="slide"
                    href="#">
                    <i class="side-menu__icon fas fa-boxes"></i> <!-- Packages Icon -->
                    <span class="side-menu__label">{{ trns('Package Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">

                    @can('read_package')
                        <!-- Package -->
                        <li class="{{ routeActive('Package.index') }}">
                            <a class="slide-item {{ routeActive('Package.index', 'active') }}"
                                href="{{ route('Package.index') }}">
                                <i class="side-menu__icon fas fa-gift"></i> <!-- Packages Icon -->
                                {{ trns(key: 'Packages') }}
                            </a>
                        </li>
                    @endcan

                    @can('read_package')
                        <!-- vendors offers Package -->
                        <li class="{{ routeActive('VendorOfferPackage.index') }}">
                            <a class="slide-item {{ routeActive('VendorOfferPackage.index', 'active') }}"
                                href="{{ route('VendorOfferPackage.index') }}">
                                <i class="side-menu__icon fas fa-user-check"></i> <!-- OwnerSubscription Icon -->
                                {{ trns(key: 'Vendor_Offer_Package') }}
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
        @endcan

        <!-- Main users Mgt Section -->


        @canany(['read_restaurant_category', 'read_restaurant', 'read_restaurant_reservation'])
            <!-- Main residence Mgt Section -->
            <li
                class="slide {{ arrRouteActive(['restaurantCategory.index', 'restaurant.index', 'RestaurantReservation.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['restaurantCategory.index', 'restaurant.index', 'RestaurantReservation.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fa fa-tasks side-menu__icon"></i>
                    <!-- Represents Mgt tasks --><!-- restaurant Category Icon -->
                    <span class="side-menu__label">{{ trns('Restaurant  Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">

                    @can('read_restaurant_category')
                        <!-- restaurant Category -->
                        <li class="{{ routeActive('restaurantCategory.index') }}">
                            <a class="slide-item {{ routeActive('restaurantCategory.index') }}"
                                href="{{ route('restaurantCategory.index') }}">
                                <i class="fa fa-layer-group side-menu__icon"></i> <!-- Places Icon -->
                                {{ trns('category') }}
                            </a>
                        </li>
                    @endcan
                    @can('read_restaurant')
                        <!-- restaurant  -->
                        <li class="{{ routeActive('restaurant.index') }}">
                            <a class="slide-item {{ routeActive('restaurant.index') }}"
                                href="{{ route('restaurant.index') }}">
                                <i class="fa fa-utensils side-menu__icon"></i><!-- Places Icon -->
                                {{ trns('Restaurant') }}
                            </a>
                        </li>
                    @endcan

                    @can('read_restaurant_reservation')
                        <li class="{{ routeActive('RestaurantReservation.index') }}">
                            <a class="slide-item  {{ Route::currentRouteName() == 'RestaurantReservation.index' ? 'active' : '' }}"
                                href="{{ route('RestaurantReservation.index') }}">
                                <i class="fa fa-calendar-check side-menu__icon"></i>
                                <span class="side-menu__label">{{ trns('Reservation') }}</span>
                            </a>
                        </li>
                    @endcan

                </ul>
            </li>
            <!-- Main users Mgt Section -->
        @endcan


        @can('read_module')
            <!-- Main Module Mgt Section -->
            <li class="slide {{ arrRouteActive(['modules.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['modules.index'], 'active') }}" data-toggle="slide"
                    href="#">
                    <i class="fa fa-tools side-menu__icon"></i> <!-- Module Mgt Icon -->
                    <span class="side-menu__label">{{ trns('module Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">

                    <!-- modules -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'modules.index' ? 'active' : '' }}"
                            href="{{ route('modules.index') }}">
                            <i class="fa fa-th-large side-menu__icon"></i> <!-- Module Icon -->
                            <span class="side-menu__label">{{ trns('Modules') }}</span>
                        </a>
                    </li>
                    <!-- modules -->

                </ul>
            </li>
        @endcan


        @canany(['read_company', 'read_bus_model', 'read_bus_reservation', 'read_car_model','car_reservations' ])
            <!-- Transportation Mgt Section -->
            <li class="slide {{ arrRouteActive(['companies.index', 'bus_models.index', 'car_models.index', 'BussReservation.index', 'car_reservations.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['companies.index', 'bus_models.index', 'car_models.index', 'BussReservation.index', 'car_reservations.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-car side-menu__icon"></i>
                    <span class="side-menu__label">{{ trns('transport Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>

                <ul class="slide-menu" style="padding-left: 0; list-style: none;">

                    @can('read_company')
                        <!-- Companies -->
                        <li class="slide">
                            <a class="side-menu__item {{ Route::currentRouteName() == 'companies.index' ? 'active' : '' }}"
                                href="{{ route('companies.index') }}">
                                <i class="fas fa-sitemap side-menu__icon"></i> <!-- Companies Icon -->
                                <span class="side-menu__label">{{ trns('companies') }}</span>
                            </a>
                        </li>
                    @endcan
                    @can('read_bus_model')
                        <!-- Bus Models -->
                        <li class="slide">
                            <a class="side-menu__item {{ Route::currentRouteName() == 'bus_models.index' ? 'active' : '' }}"
                                href="{{ route('bus_models.index') }}">
                                <i class="fas fa-bus side-menu__icon"></i> <!-- Bus Models Icon -->
                                <span class="side-menu__label">{{ trns('bus models') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('read_bus_reservation')
                        <!-- Bus Reservation -->
                        <li class="slide">
                            <a class="side-menu__item {{ Route::currentRouteName() == 'BussReservation.index' ? 'active' : '' }}"
                                href="{{ route('BussReservation.index') }}">
                                <i class="fas fa-bus side-menu__icon"></i>
                                <span class="side-menu__label">{{ trns('BussReservation') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('read_car_model')
                        <!-- car Models -->
                        <li class="slide">
                            <a class="side-menu__item {{ Route::currentRouteName() == 'car_models.index' ? 'active' : '' }}"
                                href="{{ route('car_models.index') }}">
                                <i class="fas fa-car side-menu__icon"></i> <!-- car Models Icon -->
                                <span class="side-menu__label">{{ trns('car_models') }}</span>
                            </a>
                        </li>
                    @endcan

                    @can('read_car_reservation')
                        <!-- Car Reservation -->
                        <li class="slide">
                            <a class="side-menu__item {{ Route::currentRouteName() == 'car_reservations.index' ? 'active' : '' }}"
                                href="{{ route('car_reservations.index') }}">
                                <i class="fas fa-car side-menu__icon"></i>
                                <span class="side-menu__label">{{ trns('car_reservations') }}</span>
                            </a>
                        </li>
                    @endcan
                </ul>
            </li>
            <!-- End Transportation Mgt Section -->
        @endcan
        {{--        organization --}}


        @canany(['read_organization', 'read_organization_reservation', 'read_Way_Serivce_Category', 'read_way_Service',
            'read_ways'])
            {{-- Organizations Mgt Dropdown --}}
            <li
                class="slide {{ arrRouteActive(['Organization.index', 'organization_reservations.index', 'WaySerivceCategory.index', 'wayService.index', 'ways.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['Organization.index', 'organization_reservations.index', 'ways.index', 'wayService.index', 'WaySerivceCategory.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-theater-masks side-menu__icon"></i>
                    <span class="side-menu__label">{{ trns('entertainment  Mgt') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>

                <ul class="slide-menu">
                    @can('read_way')
                        <li>
                            <a class="side-menu__item {{ Route::currentRouteName() == 'ways.index' ? 'active' : '' }}"
                                href="{{ route('ways.index') }}">
                                <i class="fa fa-film side-menu__icon"></i> <!-- وسائل الترفيه Icon -->
                                <span class="side-menu__label">{{ trns('ways') }}</span>
                            </a>
                        @endcan
                        @can('read_organization')
                            {{-- Vendors Organizations --}}
                        <li>
                            <a class="side-menu__item {{ Route::currentRouteName() == 'Organization.index' ? 'active' : '' }}"
                                href="{{ route('Organization.index') }}">
                                <i class="fa fa-gamepad side-menu__icon"></i>
                                <span class="side-menu__label">{{ trns('Organization') }}</span>
                            </a>
                        </li>
                    @endcan
                    @can('read_way_service_category')
                        <li>
                            <a class="side-menu__item {{ Route::currentRouteName() == 'WaySerivceCategory.index' ? 'active' : '' }}"
                                href="{{ route('WaySerivceCategory.index') }}">
                                <i class="fas fa-road side-menu__icon"></i>
                                <span class="side-menu__label">{{ trns('Way_Serivce_Category') }}</span>
                            </a>
                        </li>
                    @endcan
                    @can('read_way')
                        <a class="side-menu__item {{ Route::currentRouteName() == 'wayService.index' ? 'active' : '' }}"
                            href="{{ route('wayService.index') }}">
                            <i class="fa fa-concierge-bell side-menu__icon"></i> <!-- الخدمات Icon -->
                            <span class="side-menu__label">{{ trns('wayService') }}</span>
                        </a>
                </li>
            @endcan

            @can('read_organization_reservation')
                {{-- Organization Reservations --}}
                <li>
                    <a class="side-menu__item {{ Route::currentRouteName() == 'organization_reservations.index' ? 'active' : '' }}"
                        href="{{ route('organization_reservations.index') }}">
                        <i class="fas fa-calendar-alt side-menu__icon"></i>
                        <span class="side-menu__label">{{ trns('reservations') }}</span>
                    </a>
                </li>
            @endcan
        </ul>
        </li>
    @endcan

    @canany(['read_service', 'read_sub_service'])
        <!-- Main services Mgt Section -->
        <li class="slide {{ arrRouteActive(['services.index', 'sub_services.index']) }}">
            <a class="side-menu__item {{ arrRouteActive(['services.index', 'sub_services.index'], 'active') }}"
                data-toggle="slide" href="#">
                <i class="fas fa-sitemap side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('general services') }}</span>
                <i class="angle fa fa-angle-right"></i>
            </a>

            @can('read_service')
                <ul class="slide-menu">
                    <!-- services -->
                    <li class="{{ routeActive('services.index') }}">
                        <a class="slide-item {{ routeActive('services.index') }}" href="{{ route('services.index') }}">
                            <i class="fas fa-cog side-menu__icon"></i> <!-- services Icon -->
                            {{ trns('services') }}
                        </a>
                    </li>
                    <!-- services -->
                </ul>
            @endcan
            @can('read_sub_service')
                <ul class="slide-menu">
                    <!-- sub_services -->
                    <li class="{{ routeActive('sub_services.index') }}">
                        <a class="slide-item {{ routeActive('sub_services.index') }}"
                            href="{{ route('sub_services.index') }}">
                            <i class="fas fa-code-branch side-menu__icon"></i>
                            <!-- sub_services Icon -->
                            {{ trns('sub_services') }}
                        </a>
                    </li>
                    <!-- sub_services -->
                </ul>
            @endcan
        </li>
        <!-- Main locations Mgt Section -->
    @endcan

    {{--  OtherApps --}}
    @canany(['other_app'])

        <li class="slide {{ arrRouteActive(['OtherApps.index']) }}">
            <a class="side-menu__item {{ arrRouteActive(['OtherApps.index'], 'active') }}" data-toggle="slide"
                href="#">
                <i class="fas fa-key side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('other_app') }}</span>
                <i class="angle fa fa-angle-right"></i>
            </a>

            <ul class="slide-menu">
                @can('other_app')
                    <!-- OtherApps -->
                    <li class="{{ routeActive('OtherApps.index') }}">
                        <a class="slide-item {{ routeActive('OtherApps.index') }}" href="{{ route('OtherApps.index') }}">
                            <i class="fas fa-mobile-alt side-menu__icon"></i> <!-- services Icon -->
                            {{ trns('other_app') }}
                        </a>
                    </li>
                    <!-- OtherApps -->
                @endcan
            </ul>
        </li>
    @endcan
    @can('read_contact_us')
        <!-- contact us -->
        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'contactUs.index' ? 'active' : '' }}"
                href="{{ route('contactUs.index') }}">
                <i class="fas fa-envelope side-menu__icon"></i> <!-- Contact Us Icon -->
                <span class="side-menu__label">{{ trns('contact us') }}</span>
            </a>
        </li>
        <!-- contact us  -->
    @endcan

    @can('read_setting')
        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'settingIndex' ? 'active' : '' }}{{ Route::currentRouteName() == 'adminSecure_settings' ? 'active' : '' }}"
                href="{{ route('settingIndex') }}">
                <i class="fa fa-cog side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('settings') }}</span>
            </a>
        </li>
    @endcan
    <li class="slide">
        <a class="side-menu__item  {{ Route::currentRouteName() == 'adminSecure_settings.index' ? 'active' : '' }}"
            href="{{ route('adminSecure_settings.index') }}">
            <i class="fa fa-cog side-menu__icon"></i>
            <span class="side-menu__label">{{ trns('security_settings') }}</span>
        </a>
    </li>

    @can('read_role')
        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'Role.index' ? 'active' : '' }}"
                href="{{ route('Role.index') }}">
                <i class="fas fa-user-tag side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('roles') }}</span>
            </a>
        </li>
    @endcan







    <li class="slide">
        <a class="side-menu__item {{ Route::currentRouteName() == 'admin.logout' ? 'active' : '' }}"
            href="{{ route('admin.logout') }}">
            <i class="fas fa-sign-out-alt side-menu__icon"></i>
            <span class="side-menu__label">{{ trns('logout') }}</span>
        </a>
    </li>
    </ul>
</aside>
