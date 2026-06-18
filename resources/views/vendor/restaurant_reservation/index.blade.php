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
                   <div class="">
                   </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <!--begin::Table-->
                        <table class="table table-bordered w-100" id="dataTable">
                            <thead>
                            <tr class="fw-bolder text-muted bg-light">
                                <th class="min-w-25px">
                                    <input type="checkbox" id="select-all">
                                </th>
                                <th class="min-w-25px">#</th>
                                <th class="">{{ trns('user_name') }}</th>
                                <th class="">{{ trns('user_phone') }}</th>
                                <th class="">{{ trns('restaurant_id') }}</th>
                                <th class="">{{ trns('process') }}</th>
                                <th class="">{{ trns('client_count') }}</th>
                                <th class="">{{ trns('date') }}</th>
                                <th class="">{{ trns('total_price') }}</th>
                                <th class="">{{ trns('total_price_after_vat') }}</th>
                                <th class="">{{ trns('discount') }}</th>
                                <th class=" rounded-end">{{ trns('details') }}</th>
{{--                                <th class="">{{ trns('actions') }}</th>--}}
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
                                <th>{{ trns('Client Name') }}</th>
                                <td id="modalName"></td>
                            </tr>
                            <tr>
                                <th>{{ trns('menu') }}</th>
                                <td id="modalTitle"></td>
                            </tr>
                            <tr>
                                <th>{{ trns('Price') }}</th>
                                <td id="modalPrice"></td>
                            </tr>
                            <tr>
                                <th>{{ trns('Discount') }}</th>
                                <td id="modalDiscount"></td>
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
            {data: 'user_name', name: 'user_name'},
            {data: 'user_phone', name: 'user_phone'},
            {data: 'restaurant_id', name: 'restaurant_id'},
            {data: 'process', name: 'process'},
            {data: 'client_count', name: 'client_count'},
            {data: 'date', name: 'date'},
            {data: 'total_price', name: 'total_price'},
            {data: 'total_price_after_vat', name: 'total_price_after_vat'},
            {data: 'discount', name: 'discount'},
            {data: 'details', name: 'details'},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
        showData('{{route($route.'.index')}}', columns);

        // Delete Using Ajax
        {{--deleteScript('{{route($route.'.destroy',':id')}}');--}}
        {{--deleteSelected('{{route($route.'.deleteSelected')}}');--}}

        {{--updateColumnSelected('{{route($route.'.updateColumnSelected')}}');--}}


        {{--// Add Using Ajax--}}
        {{--showAddModal('{{route($route.'.create')}}');--}}
        {{--addScript();--}}
        {{--// Add Using Ajax--}}
        {{--showEditModal('{{route($route.'.edit',':id')}}');--}}
        {{--editScript();--}}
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
                const name = $(this).data('name');
                const title = $(this).data('details-title');
                const price = $(this).data('details-price');
                const discount = $(this).data('details-discount');

                $('#modalName').text(name);
                $('#modalTitle').text(title);
                $('#modalPrice').text(price);
                $('#modalDiscount').text(discount);
            });
        });

    </script>


@endsection


