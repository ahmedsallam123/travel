@php use App\Models\Admin; @endphp
@extends('admin/layouts/master')
@section('title')
    {{ config()->get('app.name') }} | {{ trns('Admin') }}
@endsection
@section('page_name')
    {{ trns('Admin') }}
@endsection
@section('content')
    <style>
        .chart-item {
            display: none;
        }

        .chart-item.active {
            display: block;
        }
    </style>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">{{ trns('Dashboard Overview') }}</h3>
                    <button class="btn btn-danger" id="clear_Cache_btn" data-bs-toggle="modal" data-bs-target="#clear_Cache">
                        <i class="fas fa-trash ml-2"></i>{{ trns('clear_Cache') }}
                    </button>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="chartSelector" class="form-label font-weight-bold">{{ trns('Select Chart View') }}</label>
                            <select id="chartSelector" class="form-control select2">
                                <option value="users">{{ trns('users_counts') }}</option>
                                <option value="offers">{{ trns('Offers') }}</option>
                                <option value="places">{{ trns('Places') }}</option>
                                <option value="accomodation">{{ trns('Accomodation') }}</option>
                                <option value="restaurant">{{ trns('Restaurant') }}</option>
                                <option value="organization">{{ trns('Organization') }}</option>
                                <option value="transportation">{{ trns('Transportation') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="charts-container">
                        <div class="chart-item active" data-chart="users">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('users_counts') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartUsers"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="offers">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Offers') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartOffers"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="places">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Places') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartPlaces"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="accomodation">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Accomodation') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartAccomodation"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="restaurant">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Restaurant') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartRestaurant"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="organization">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Organization') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartOrganization"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="chart-item" data-chart="transportation">
                            <div class="card shadow-none">
                                <div class="card-body p-0">
                                    <h4 class="mb-4 text-center">{{ trns('Transportation') }}</h4>
                                    <div class="chart-container" style="position: relative; height:400px;">
                                        <canvas id="beneficiariesChartTransportation"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <div class="row">
        <!-- User Management Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-users mr-2"></i>{{ trns('User Management') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Admin') }}</h2>
                                    <p class="text-white mb-0">{{ trns('admins Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-user-check text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('User') }}</h2>
                                    <p class="text-white mb-0">{{ trns('users Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-users text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Vendor') }}</h2>
                                    <p class="text-white mb-0">{{ trns('vendors Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-shopping-bag text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Offers & Suitcases Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-gift mr-2"></i>{{ trns('Offers & Promotions') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Offer') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Offers Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-tag text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Suitcase') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Suitcases_Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-briefcase text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Coupon') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Coupons Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-percent text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Locations Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-map-pin mr-2"></i>{{ trns('Geography & Infrastructure') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('City') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Citys Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-map text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Country') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Countries Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-globe text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('ModelFacility') }}</h2>
                                    <p class="text-white mb-0">{{ trns('ModelFacility Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-home text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accommodations Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-home mr-2"></i>{{ trns('Accommodations') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Room') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Rooms Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-box text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $RoomReservation }}</h2>
                                    <p class="text-white mb-0">{{ trns('RoomReservations Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-calendar text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Lodge') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Lodges Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-sidebar text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dining Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-coffee mr-2"></i>{{ trns('Restaurants & Dining') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('RestaurantCategory') }}</h2>
                                    <p class="text-white mb-0">{{ trns('RestaurantCategorys Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-list text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $RestaurantReservation }}</h2>
                                    <p class="text-white mb-0">{{ trns('RestaurantReservations Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-calendar text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Restaurant') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Restaurants Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-music text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transportation Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-truck mr-2"></i>{{ trns('Transportation') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Company') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Companys Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-truck text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $BusReservation }}</h2>
                                    <p class="text-white mb-0">{{ trns('BusReservations Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-calendar text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('LodgeRule') }}</h2>
                                    <p class="text-white mb-0">{{ trns('LodgeRules Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-settings text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organizations Category -->
        <div class="col-12 mb-4">
            <h4 class="mb-3"><i class="fe fe-briefcase mr-2"></i>{{ trns('Organizations') }}</h4>
            <div class="row">
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-primary-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Way') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Ways Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-corner-up-right text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-success-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $OrganizationReservation }}</h2>
                                    <p class="text-white mb-0">{{ trns('OrganizationReservations Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-calendar text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12 col-md-4">
                    <div class="card bg-warning-gradient img-card box-success-shadow">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ GetCount('Organization') }}</h2>
                                    <p class="text-white mb-0">{{ trns('Organizations Count') }}</p>
                                </div>
                                <div class="ml-auto">
                                    <i class="fe fe-home text-white fs-30 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

                {{-- end of numbers --}}

                {{--                    charts --}}




    <!-- Clear Cache Modal -->
    <div class="modal fade" id="clear_Cache" tabindex="-1" role="dialog" aria-labelledby="clearCacheModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="clearCacheModalLabel">{{ trns('clear_Cache') }}</h5>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>{{ trns('are_you_sure_you_want_to_clear_cache') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal">{{ trns('close') }}</button>
                    <button type="button" class="btn btn-danger" id="confirm_clear_cache">{{ trns('clear_Cache') }}</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        $(document).on('click', '#confirm_clear_cache', function() {
            $.ajax({
                url: "{{ route('admin.clear_cache') }}",
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    toastr.success("{{ trns('cache_cleared_successfully') }}");
                    $('#clear_Cache').modal('hide');
                },
                error: function() {
                    toastr.error("{{ trns('something_went_wrong') }}");
                }
            });
        });
    </script>


    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartUsers').getContext('2d');

            let admins = {{ GetCount('Admin') }};
            let User = {{ GetCount('User') }};
            let Vendor = {{ GetCount('Vendor') }};
            const beneficiariesChartUsers = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('users_count') }}', '{{ trns('admins_count') }}',
                        '{{ trns('vendors_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('users_count') }}',
                        data: [User, admins, Vendor], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('users_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>

    {{--    offers charts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartOffers').getContext('2d');

            let admins = {{ GetCount('Offer') }};
            let User = {{ GetCount('Coupon') }};
            let Vendor = {{ GetCount('Suitcase') }};
            const beneficiariesChartOffers = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('Coupon_count') }}', '{{ trns('Offer_count') }}',
                        '{{ trns('Suitcase_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('Offers_count') }}',
                        data: [User, admins, Vendor], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Offer_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{--    places charts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartPlaces').getContext('2d');

            let City = {{ GetCount('City') }};
            let Country = {{ GetCount('Country') }};
            const beneficiariesChartPlaces = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('Country_count') }}', '{{ trns('City_count') }}'],
                    datasets: [{
                        label: '{{ trns('Places_count') }}',
                        data: [Country, City], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Places_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{--    Accomodation charts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartAccomodation').getContext('2d');

            let Place = {{ GetCount('Place') }};
            let Room = {{ GetCount('Room') }};
            let Restaurant = {{ GetCount('Restaurant') }};
            let Lodge = {{ GetCount('Lodge') }};
            const beneficiariesChartAccomodation = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('Room_count') }}', '{{ trns('Place_count') }}',
                        '{{ trns('Restaurant_count') }}', '{{ trns('Lodge_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('Accomodation_count') }}',
                        data: [Room, Place, Restaurant, Lodge], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Accomodation_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{--    restaurant charts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartRestaurant').getContext('2d');

            let RestaurantCategory = {{ GetCount('RestaurantCategory') }};
            let RestaurantReservation = {{ GetCount('RestaurantReservation') }};
            let Restaurant = {{ GetCount('Restaurant') }};
            const beneficiariesChartRestaurant = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('RestaurantReservation_count') }}',
                        '{{ trns('RestaurantCategory_count') }}', '{{ trns('Restaurant_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('Restaurants & Dining') }}',
                        data: [RestaurantReservation, RestaurantCategory,
                            Restaurant
                        ], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Restaurants & Dining') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{--    Organization charts --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartOrganization').getContext('2d');

            let Way = {{ GetCount('Way') }};
            let Organization = {{ GetCount('Organization') }};
            let OrganizationReservation = {{ GetCount('OrganizationReservation') }};
            const beneficiariesChartOrganizationtion = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('Organization_count') }}', '{{ trns('Way_count') }}',
                        '{{ trns('OrganizationReservation_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('Organization_count') }}',
                        data: [Organization, Way,
                            OrganizationReservation
                        ], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Organization_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    {{--    Transportation charts --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('beneficiariesChartTransportation').getContext('2d');

            let Company = {{ GetCount('Company') }};
            let BusReservation = {{ GetCount('BusReservation') }};
            console.log(BusReservation)
            let CompanySituation = {{ GetCount('CompanySituation') }};
            const beneficiariesChartTransportation = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['{{ trns('BusReservation_count') }}', '{{ trns('Company_count') }}',
                        '{{ trns('CompanySituation_count') }}'
                    ],
                    datasets: [{
                        label: '{{ trns('Transportation_count') }}',
                        data: [BusReservation, Company,
                            CompanySituation
                        ], // Replace with your actual data
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.5)',
                            'rgba(75, 192, 192, 0.5)',
                            'rgba(255, 99, 132, 0.5)',
                            'rgba(255, 206, 86, 0.5)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 99, 132, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 6.0,
                            ticks: {
                                stepSize: 0.5,
                                callback: function(value) {
                                    return value.toFixed(1);
                                }
                            },
                            title: {
                                display: true,
                                text: '{{ trns('Transportation_count') }}',
                                font: {
                                    size: 14
                                }
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: '{{ trns('counts') }}',
                                font: {
                                    size: 14
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>







    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selector = document.getElementById('chartSelector');
            const chartItems = document.querySelectorAll('.chart-item');

            // selector.value = "users";


            document.querySelector(`.chart-item[data-chart="${selector.value}"]`)?.classList.add('active');


            selector.addEventListener('change', function() {

                chartItems.forEach(item => item.classList.remove('active'));


                const selectedValue = this.value;
                const selectedChart = document.querySelector(`.chart-item[data-chart="${selectedValue}"]`);
                if (selectedChart) {
                    selectedChart.classList.add('active');
                }
            });
        });
    </script>
@endsection
