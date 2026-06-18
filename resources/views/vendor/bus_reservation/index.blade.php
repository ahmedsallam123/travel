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
                    <h3 class="card-title"> </h3>
{{--                    <div class="">--}}
{{--                        <button class="btn btn-secondary btn-icon text-white addBtn">--}}
{{--									<span>--}}
{{--										<i class="fe fe-plus"></i>--}}
{{--                                    </span> {{ trns('add_new') }}--}}
{{--                                </button>--}}
{{--                        <button class="btn btn-danger btn-icon text-white" id="bulk-delete">--}}
{{--                            <span><i class="fe fe-trash"></i></span> {{ trns('delete selected') }}--}}
{{--                        </button>--}}

{{--                        <button class="btn btn-secondary btn-icon text-white" id="bulk-update">--}}
{{--                            <span><i class="fe fe-trending-up"></i></span> {{ trns('update selected') }}--}}
{{--                        </button>--}}
{{--                    </div>--}}
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <!--begin::Table-->
                        <table class="table table-bordered text-nowrap w-100" id="dataTable">
                            <thead>
                            <tr class="fw-bolder text-muted bg-light">
                                <th class="min-w-25px">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th class="min-w-25px">#</th>
                                <th class="min-w-50px rounded-end">{{ trns('reference_id') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('user_id') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('process') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('departure_guests') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('return_bus_time_id') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('total_price') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('total_price_after_vat') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('discount') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('departure_guests') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('return_guests') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('departure_date') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('return_guests') }}</th>
                                <th class="min-w-50px rounded-end">{{ trns('details') }}</th>
{{--                                <th class="min-w-50px rounded-end">{{ trns('actions') }}</th>--}}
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


        <!-- Modal -->
        <div class="modal fade" id="DetailsModel" tabindex="-1" aria-labelledby="DetailsModelLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DetailsModelLabel">{{ trns('Reservation Details') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <table class="table table-bordered table-striped">
                            <tbody>

                            <tr>
                                <th>{{ trns('char_number') }}</th>
                                <td id="modelNumber"></td>
                            </tr>

                            <tr>
                                <th>{{ trns('bus_model_id') }}</th>
                                <td id="bus_model_id"></td>
                            </tr>
                            <tr>
                                <th>{{ trns('companyName') }}</th>
                                <td id="name"></td>
                            </tr>


                            </tbody>
                        </table>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('Close') }}</button>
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
            {data: 'id', name: 'id'},
            {data: 'reference_id', name: 'reference_id'},
            {data: 'user_id', name: 'user_id'},
            {data: 'process', name: 'process'},
            {data: 'departure_guests', name: 'departure_guests'},
            {data: 'return_bus_time_id', name: 'return_bus_time_id'},
            {data: 'total_price', name: 'total_price'},
            {data: 'total_price_after_vat', name: 'total_price_after_vat'},
            {data: 'discount', name: 'discount'},
            {data: 'departure_guests', name: 'departure_guests'},
            {data: 'return_guests', name: 'return_guests'},
            {data: 'departure_date', name: 'departure_date'},
            {data: 'return_guests', name: 'return_guests'},
            {data: 'details', name: 'details'},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
        showData('{{route($route.'.index')}}', columns);


    </script>

       <script>
        // for status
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



    </script>


    <script>
        $(document).ready(function () {
            $(document).on('click', '.DetailsBtn', function () {
                const char_number = $(this).data('details-char_number');
                const bus_model_id = $(this).data('details-bus_model_id');
                const name = $(this).data("name");


                $('#modelNumber').html(char_number);
                $('#bus_model_id').text(bus_model_id);
                $("#name").text(name);


            });
        });

    </script>


@endsection


