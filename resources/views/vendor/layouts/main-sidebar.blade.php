<div class="app-sidebar__overlay" data-toggle="sidebar"></div>
<aside class="app-sidebar">
    <div class="side-header">
        <a class="header-brand1" href="{{ route('vendorHome') }}">
            <img src="{{ isset($setting) ? getFile($setting->where('guard_name', 'admin')->where('key', '=', 'logo')->first()?->value) : '' }}"
                class="header-brand-img" alt="logo">
        </a>
    </div>

    <ul class="side-menu">
        <li>
            <h3>{{ trns('elements') }}</h3>

        </li>

        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'vendorHome' ? 'active' : '' }}"
                href="{{ route('vendorHome') }}">
                <i class="fa fa-home side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('home') }}</span>
            </a>
        </li>

        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'offersVendor.index' ? 'active' : '' }}"
                href="{{ route('offersVendor.index') }}">
                <i class="fa fa-toggle-off side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('offers') }}</span>
            </a>
        </li>

        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'suitcaseVendor.index' ? 'active' : '' }}"
                href="{{ route('suitcaseVendor.index') }}">
                <i class="fa fa-satellite side-menu__icon"></i> <!-- Suitcases Icon -->
                <span class="side-menu__label">{{ trns('suitcases') }}</span>
            </a>
        </li>

        <li>
            <a class="side-menu__item {{ Route::currentRouteName() == 'offers_packages.index' ? 'active' : '' }}"
                href="{{ route('offers_packages.index') }}">
                <i class="fas fa-calendar-check side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('offers_packages') }}</span>
            </a>
        </li>

        @if (vendor_has_module(1))
            <li class="slide {{ arrRouteActive(['lodgeRules.index', 'rooms.index', 'VendorRoomReservation.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['lodgeRules.index', 'rooms.index', 'VendorRoomReservation.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-hospital-user side-menu__icon"></i> <!-- Transportation Icon -->
                    <span class="side-menu__label">{{ trns('Residents management') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>

                <ul class="slide-menu" style="list-style: none;">
                    <li class="slide" style="list-style: none;">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'lodgeRules.index' ? 'active' : '' }}"
                            href="{{ route('lodgeRules.index') }}">
                            <i class="fa fa-clipboard side-menu__icon"></i> <!-- Lodge Rule Icon -->
                            <span class="side-menu__label">{{ trns('lodge_rules') }}</span>
                        </a>
                    </li>

                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'rooms.index' ? 'active' : '' }}"
                            href="{{ route('rooms.index') }}">
                            <i class="fas fa-bed side-menu__icon"></i>

                            <span class="side-menu__label">{{ trns('rooms') }}</span>
                        </a>
                    </li>

                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'VendorRoomReservation.index' ? 'active' : '' }}"
                            href="{{ route('VendorRoomReservation.index') }}">
                            <i class="fas fa-bed side-menu__icon"></i>

                            <span class="side-menu__label">{{ trns('Room Reservation') }}</span>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        {{-- Residents dropdonwn --}}
        @if (vendor_has_module(4))
            {{-- Entertainment Dropdown --}}
            <li
                class="slide {{ arrRouteActive(['OrganizationHours.index', 'VendorOrganization_reservations.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['OrganizationHours.index', 'VendorOrganization_reservations.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-theater-masks side-menu__icon"></i>
                    <span class="side-menu__label">{{ trns('Entertainments management') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>

                <ul class="slide-menu">
                    {{-- Organization Hours --}}
                    <li>
                        <a class="side-menu__item {{ Route::currentRouteName() == 'OrganizationHours.index' ? 'active' : '' }}"
                            href="{{ route('OrganizationHours.index') }}">
                            <i class="far fa-clock side-menu__icon"></i>
                            <span class="side-menu__label">{{ trns('organization_hours') }}</span>
                        </a>
                    </li>

                    {{-- Organization Reservations --}}
                    <li>
                        <a class="side-menu__item {{ Route::currentRouteName() == 'VendorOrganization_reservations.index' ? 'active' : '' }}"
                            href="{{ route('VendorOrganization_reservations.index') }}">
                            <i class="fas fa-calendar-check side-menu__icon"></i>
                            <span class="side-menu__label">{{ trns('organization_reservations') }}</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif



        @if (vendor_has_module(4))
            <!-- wayService -->
            <li class="slide">
                <a class="side-menu__item  {{ Route::currentRouteName() == 'VendorWayService.index' ? 'active' : '' }}"
                    href="{{ route('VendorWayService.index') }}">
                    <i class="fas fa-concierge-bell side-menu__icon"></i> <!-- Way Service Icon -->
                    <span class="side-menu__label">{{ trns('way_Service') }}</span>
                </a>
            </li>
            <!-- wayService -->
        @endif


        @if (vendor_has_module(3))
            <li
                class="slide {{ arrRouteActive(['vendorRestaurants.index', 'restaurant_menu.index', 'restaurantVendorReservation.index', 'restaurant_menu_categories.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['vendorRestaurants.index', 'restaurant_menu.index', 'restaurantVendorReservation.index', 'restaurant_menu_categories.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-hotel side-menu__icon"></i> <!-- Transportation Icon -->
                    <span class="side-menu__label">{{ trns('Restaurants management') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'vendorRestaurants.index' ? 'active' : '' }}"
                            href="{{ route('vendorRestaurants.index') }}">
                            <i class="fas fa-home side-menu__icon"></i> <!-- Residence Icon -->
                            <span class="side-menu__label">{{ trns('restaurants') }}</span>
                        </a>
                    </li>
                </ul>

                <ul class="slide-menu">
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'restaurant_menu_categories' ? 'active' : '' }}"
                            href="{{ route('restaurant_menu_categories.index') }}">
                            <i class="fas fa-concierge-bell side-menu__icon"></i> <!-- Way Service Icon -->
                            <span class="side-menu__label">{{ trns('restaurant_menu_categories') }}</span>
                        </a>
                    </li>
                </ul>


                <ul class="slide-menu">
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'restaurant_menu.index' ? 'active' : '' }}"
                            href="{{ route('restaurant_menu.index') }}">
                            <i class="fas fa-home side-menu__icon"></i> <!-- Residence Icon -->
                            <span class="side-menu__label">{{ trns('Restaurant menu') }}</span>
                        </a>
                    </li>
                </ul>

                <ul class="slide-menu">
                    <!-- restaurant reservation  -->
                    <li class="{{ routeActive('restaurantVendorReservation.index') }}">
                        <a class="slide-item {{ routeActive('restaurantVendorReservation.index') }}"
                            href="{{ route('restaurantVendorReservation.index') }}">
                            <i class="fa fa-map-marker-alt side-menu__icon"></i> <!-- Places Icon -->
                            {{ trns('restaurant Reservation ') }}
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (vendor_has_module(2))
            <!-- Transportation Management Section -->
            <li
                class="slide {{ arrRouteActive(['company_situations.index', 'buses.index', 'cars.index', 'bus_chairs.index', 'VendorBussReservation.index']) }}">
                <a class="side-menu__item {{ arrRouteActive(['company_situations.index', 'buses.index', 'bus_chairs.index'], 'active') }}"
                    data-toggle="slide" href="#">
                    <i class="fas fa-car side-menu__icon"></i> <!-- Transportation Icon -->
                    <span class="side-menu__label">{{ trns('transport management') }}</span>
                    <i class="angle fa fa-angle-right"></i>
                </a>
                <ul class="slide-menu">
                    <!-- Buses -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'buses.index' ? 'active' : '' }}"
                            href="{{ route('buses.index') }}">
                            <i class="fas fa-bus-alt side-menu__icon"></i> <!-- Bus Station Icon -->
                            <span class="side-menu__label">{{ trns('Buses') }}</span>
                        </a>
                    </li>
                    <!-- Buses -->

                    <!-- VendorBussReservation -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'VendorBussReservation.index' ? 'active' : '' }}"
                            href="{{ route('VendorBussReservation.index') }}">
                            <i class="fas fa-bus-alt side-menu__icon"></i> <!-- Bus Station Icon -->
                            <span class="side-menu__label">{{ trns('Buss Reservation') }}</span>
                        </a>
                    </li>
                    <!-- VendorBussReservation -->

                    <!-- Bus chairs -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'bus_chairs.index' ? 'active' : '' }}"
                            href="{{ route('bus_chairs.index') }}">
                            <i class="fas fa-chair side-menu__icon"></i> <!-- Chair Icon -->
                            <span class="side-menu__label">{{ trns('Bus chairs') }}</span>
                        </a>
                    </li>
                    <!-- Bus chairs -->

                    <!-- company_situations -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'company_situations.index' ? 'active' : '' }}"
                            href="{{ route('company_situations.index') }}">
                            <i class="fas fa-map-marker-alt side-menu__icon"></i>
                            <!-- Suggests a location, possibly a station -->
                            <span class="side-menu__label">{{ trns('company situations') }}</span>
                        </a>
                    </li>

                    <!-- cars -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'cars.index' ? 'active' : '' }}"
                            href="{{ route('cars.index') }}">
                            <i class="fas fa-car-alt side-menu__icon"></i> 
                            <span class="side-menu__label">{{ trns('cars') }}</span>
                        </a>
                    </li>
                    <!-- cars -->

                    <!-- car_driver-->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'cars_driver.index' ? 'active' : '' }}"
                            href="{{ route('cars_driver.index') }}">
                            <i class="fas fa-user-tie side-menu__icon"></i> 
                            <span class="side-menu__label">{{ trns('cars_driver') }}</span>
                        </a>
                    </li>
                    <!-- car_driver -->
                    
                    
                    <!-- VendorCarsReservation -->
                    <li class="slide">
                        <a class="side-menu__item  {{ Route::currentRouteName() == 'VendorCarsReservation.index' ? 'active' : '' }}"
                            href="{{ route('VendorCarsReservation.index') }}">
                            <i class="fas fa-car-alt side-menu__icon"></i> 
                            <span class="side-menu__label">{{ trns('car_reservations') }}</span>
                        </a>
                    </li>
                    <!-- VendorBussReservation -->

                    
                </ul>
            </li>

            <li class="slide">
                <a class="side-menu__item  {{ Route::currentRouteName() == 'VendorContactUs' ? 'active' : '' }}"
                    href="{{ route('VendorContactUs') }}">
                    <i class="fas fa-concierge-bell side-menu__icon"></i> <!-- Way Service Icon -->
                    <span class="side-menu__label">{{ trns('contactUs') }}</span>
                </a>
            </li>
            <!-- Transportation Management Section -->
        @endif



        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'vendorSetting.index' ? 'active' : '' }}"
                href="{{ route('vendorSetting.index') }}">
                <i class="fa fa-cog side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('settings') }}</span>
            </a>
        </li>
        <li class="slide">
            <a class="side-menu__item  {{ Route::currentRouteName() == 'secure_settings.index' ? 'active' : '' }}"
                href="{{ route('secure_settings.index') }}">
                <i class="fa fa-cog side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('security_settings') }}</span>
            </a>
        </li>
        

        <li class="slide">
            <a class="side-menu__item {{ Route::currentRouteName() == 'vendor.logout' ? 'active' : '' }}"
                href="{{ route('vendor.logout') }}">
                <i class="fas fa-sign-out-alt side-menu__icon"></i>
                <span class="side-menu__label">{{ trns('logout') }}</span>
            </a>
        </li>

    </ul>
</aside>
