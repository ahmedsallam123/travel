<div class="modal-body">
    <div class="row mb-4">
        <div class="col-md-4 text-center">
            <img src="{{ asset($vendor->image ? 'storage/'.$vendor->image : 'assets/uploads/default.png') }}"
                 alt="{{ $vendor->name }}"
                 class="img-fluid rounded-circle shadow"
                 style="width: 150px; height: 150px; object-fit: cover;">
        </div>
        <div class="col-md-8">
            <h3 class="mb-3">{{ $vendor->name }}</h3>
            <div class="row">
                <div class="col-6 mb-2">
                    <strong>{{ trns('email') }}:</strong>
                    <p class="text-muted">{{ $vendor->email }}</p>
                </div>
                <div class="col-6 mb-2">
                    <strong>{{ trns('phone') }}:</strong>
                    <p class="text-muted">{{ $vendor->phone }}</p>
                </div>
                <div class="col-6 mb-2">
                    <strong>{{ trns('username') }}:</strong>
                    <p class="text-muted">{{ $vendor->username }}</p>
                </div>
                <div class="col-6 mb-2">
                    <strong>{{ trns('national_id') }}:</strong>
                    <p class="text-muted">{{ $vendor->national_id }}</p>
                </div>
                <div class="col-6 mb-2">
                    <strong>{{ trns('status') }}:</strong>
                    <span class="badge {{ $vendor->status == 1 ? 'badge-success' : 'badge-danger' }}">
                        {{ $vendor->status == 1 ? trns('active') : trns('inactive') }}
                    </span>
                </div>
                <div class="col-12 mb-2">
                    <strong>{{ trns('modules') }}:</strong>
                    <div class="mt-1">
                        @foreach($vendor->vendor_modules as $vm)
                            <span class="badge badge-info">{{ $vm->module->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>

    @if($organizationCount <= 0 && $lodgeCount <= 0 && $companyCount <= 0 && $restaurantCount <= 0 )
        <div class="text-center py-5">
            <h3 class="text-danger"> {{trns("the vendor don't have any data yet .")}} </h3>
        </div>
    @else
        <h4 class="mb-4">{{ trns('statistics') }}</h4>
        @if($organizationCount > 0 )
            <div class="row">
                <div class="col-6">
                    <div class="card bg-primary-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $organizationCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('organization Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-users text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="card bg-primary-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $organizationReservationCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('organization Reservation ') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-calendar text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{--                company count --}}
        @if($companyCount > 0)
            <div class="row">
                <div class="col-6">
                    <div class="card bg-info-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $companyCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('company Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-briefcase text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card bg-info-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $BussCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('Bus Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-truck text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif


        @if($restaurantCount > 0)
            <div class="row">
                <div class="col-6">
                    <div class="card bg-success-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $restaurantCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('restaurant Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-shopping-cart text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="card bg-success-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $retaurantReservationCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('restaurant reservation Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-list text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{--                lodge count --}}
        @if($lodgeCount > 0)
            <div class="row">
                <div class="col-6">
                    <div class="card bg-warning-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $lodgeCount }}</h2>
                                    <p class="text-white mb-0"> {{ trns('lodge Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-home text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-6">
                    <div class="card bg-warning-gradient img-card box-success-shadow border-0">
                        <div class="card-body">
                            <div class="d-flex">
                                <div class="text-white">
                                    <h2 class="mb-0 number-font">{{ $rooms }}</h2>
                                    <p class="text-white mb-0"> {{ trns('rooms Count') }}</p>
                                </div>
                                <div class="mr-auto">
                                    <i class="fe fe-grid text-white fs-30 ml-2 mt-2"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="mb-3">{{ trns('lodges') }} ({{ trns('tourist areas') }})</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered border-top-0">
                            <thead>
                                <tr>
                                    <th>{{ trns('name') }}</th>
                                    <th>{{ trns('stars') }}</th>
                                    <th>{{ trns('location') }}</th>
                                    <th>{{ trns('status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($lodges as $l)
                                    <tr>
                                        <td>{{ $l->name }}</td>
                                        <td>
                                            @for($i=0; $i<$l->stars; $i++)
                                                <i class="fa fa-star text-warning"></i>
                                            @endfor
                                        </td>
                                        <td>
                                            <a href="{{ $l->location }}" target="_blank" class="btn btn-sm btn-info">
                                                <i class="fe fe-map-pin"></i> {{ trns('location') }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge {{ $l->status == 1 ? 'badge-success' : 'badge-danger' }}">
                                                {{ $l->status == 1 ? trns('active') : trns('inactive') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            @if(count($organizations) > 0)
            <div class="row mt-4">
                <div class="col-12">
                    <h5 class="mb-3">{{ trns('organizations') }} ({{ trns('tourist companies') }})</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered border-top-0">
                            <thead>
                                <tr>
                                    <th>{{ trns('name') }}</th>
                                    <th>{{ trns('phone') }}</th>
                                    <th>{{ trns('whatsapp') }}</th>
                                    <th>{{ trns('status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($organizations as $org)
                                    <tr>
                                        <td>{{ $org->name }}</td>
                                        <td>{{ $org->phone }}</td>
                                        <td>
                                            @if($org->whatsapp)
                                                <a href="https://wa.me/{{ $org->whatsapp }}" target="_blank" class="btn btn-sm btn-success">
                                                    <i class="fa fa-whatsapp"></i> {{ $org->whatsapp }}
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge {{ $org->status == 1 ? 'badge-success' : 'badge-danger' }}">
                                                {{ $org->status == 1 ? trns('active') : trns('inactive') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        @endif
    @endif
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
</div>