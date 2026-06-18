@extends('vendor/layouts/master')

@section('title')
    {{ config()->get('app.name') }} | {{ $bladeName }}
@endsection
@section('page_name')
    {{ $bladeName }}
@endsection
@section('content')

    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex align-items-end gap-2 flex-wrap w-100">

                    
                        <div class="col-md-2">
                            <label for="driver_name">{{ trns('driver_name') }}</label>
                            <input type="text" class="form-control" id="driver_name">
                        </div>

                        <div class="col-md-2">
                            <label for="car_code">{{ trns('car_code') }}</label>
                            <input type="text" class="form-control" id="car_code">
                        </div>

                        <div class="col-md-2">
                            <label for="userName">{{ trns('userName') }}</label>
                            <input type="text" class="form-control" id="userName">
                        </div>

                        
                        <div class="col-2md d-flex gap-2">
                            <button class="btn btn-primary btn-icon text-white addBtn"
                                    title="{{ trns('add') }}">
                                <i class="fe fe-plus"></i>
                            </button>
                        </div>
                            <button class="btn btn-danger btn-icon text-white" id="bulk-delete">
                                <span><i class="fe fe-trash"></i></span> {{ trns('delete selected') }}
                            </button>

                            <button class="btn btn-secondary btn-icon text-white" id="bulk-update">
                                <span><i class="fe fe-trending-up"></i></span> {{ trns('update selected') }}
                            </button>

                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                       
                        <table class="table table-bordered text-nowrap w-100" id="dataTable">
                            <thead>
                            <tr class="fw-bolder text-muted bg-light">
                                <th class="min-w-25px">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th class="min-w-25px">#</th>
                                <th class="min-w-50px rounded-end">{{ trns('user') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('car') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('from_city') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('to_city') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('driver') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('pickup_date') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('return_date') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('pickup_location') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('return_location') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('total_price_after_vat') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('days_count') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('status') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('actions') }}</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!--Delete MODAL -->
        <div class="modal fade" id="delete_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog " role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ trns('delete') }}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <input id="delete_id" name="id" type="hidden">
                        <p>{{  trns('are_you_sure_you_want_to_delete_this_obj')}} <span id="title"
                                                                                        class="text-danger"></span>?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-bs-dismiss="modal" id="dismiss_delete_modal">
                            {{ trns('close') }}
                        </button>
                        <button type="button" class="btn btn-danger" id="delete_btn">{{ trns('delete') }} !</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- MODAL CLOSED -->

        <!-- Create Or Edit Modal -->
        <div class="modal fade" id="editOrCreate" data-backdrop="static" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="example-Modal3">{{  trns('object_details')}}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" id="modal-body">

                    </div>
                </div>
            </div>
        </div>
        <!-- Create Or Edit Modal -->

        <!-- delete selected  Modal -->
        <div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog"
             aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConfirmModalLabel">{{ trns('confirm_deletion') }}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>{{ trns("are_you_sure_you_want_to_delete_selected_items") }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">{{ trns('cancel') }}</button>
                        <button type="button" class="btn btn-danger"
                                id="confirm-delete-btn">{{ trns('delete') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- delete selected  Modal -->


        <!-- update cols selected  Modal -->
        <div class="modal fade" id="updateConfirmModal" tabindex="-1" role="dialog"
             aria-labelledby="updateConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConfirmModalLabel">{{ trns('confirm_change') }}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p>{{ trns("are_you_sure_you_want_to_update_selected_items") }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">{{ trns('cancel') }}</button>
                        <button type="button" class="btn btn-send" id="confirm-update-btn">{{ trns('update') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- delete selected  Modal -->
    </div>
    @include('admin/layouts/myAjaxHelper')
@endsection

@section('ajaxCalls')
    <script>
        var columns = [
            {
                data: 'checkbox',
                name: 'checkbox',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    return `<input type="checkbox" class="delete-checkbox" value="${row.id}">`;
                }
            },
            {
                data: 'id',
                name: 'id'
            },
            {
                data: 'user_id',
                name: 'user_id'
            },
            {
                data: 'car_code',
                name: 'car_code'
            },
            {
                data: 'from_city_id',
                name: 'from_city_id'
            },
            {
                data: 'to_city_id',
                name: 'to_city_id'
            },
            {
                data: 'driver_name',
                name: 'driver_name'
            },
            {
                data: 'pickup_date',
                name: 'pickup_date'
            },
            {
                data: 'return_date',
                name: 'return_date'
            },
            {
                data: 'pickup_location',
                name: 'pickup_location'
            },
            {
                data: 'return_location',
                name: 'return_location'
            },
            {
                data: 'total_price',
                name: 'total_price'
            },
            {
                data: 'days_count',
                name: 'days_count'
            },
            {
                data: 'status',
                name: 'status'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            }
        ]
        showData('{{route($route.'.index')}}', columns, function (d) {
            d.userName = $('#userName').val();
            d.driver = $('#driver_name').val();
            d.car = $('#car_code').val();
        });

        $(document).on('input change', '#userName, #driver_name, #car_code', function() {
            $('#dataTable').DataTable().ajax.reload();
        });

        
        deleteScript('{{route($route.'.destroy',':id')}}');
        deleteSelected('{{route($route.'.deleteSelected')}}');

        updateColumnSelected('{{route($route.'.updateColumnSelected')}}');


        
        showAddModal('{{route($route.'.create')}}', '{{ trns('create_car_reservations') }}');
        addScript();
        
        showEditModal('{{route($route.'.edit',':id')}}', '{{ trns('update_car_reservations') }}');
        editScript();
    </script>

    {{-- <script>
        
        $(document).on('click', '.statusBtn', function() {
            let id = $(this).data('id');

            var val = $(this).is(':checked') ? 1 : 0;

            let ids = [id];

            $.ajax({
                type: 'POST',
                url: '{{ route($route . '.updateColumnSelected') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'ids': ids,
                },
                success: function(data) {
                    if (data.status === 200) {
                        if (val !== 0) {
                            toastr.success('Success', "");                        } else {
                            toastr.warning('Success', "");                        }
                    } else {
                        toastr.error('Error', "");                    }
                },
                error: function() {
                    toastr.error('Error', "{{ trns('something_went_wrong') }}");
                }
            });
        });



    </script> --}}

    <script>
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    </script>



@endsection


