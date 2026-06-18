@extends('admin/layouts/master')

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
                    <div class="row">
                        <div class="col-6">
                            <label class="  ">{{ trns('filter by vendor') }}</label>
                            <select class="form-control " name="vendor_id" id="selectVendor">
                                <option value="show all" selected>{{ trns('show_all') }}</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->name }}">{{ $vendor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label>{{ trns('total nights') }}</label>
                            <input type="number" class="form-control  " id="totalNights" min = "1">
                        </div>
                    </div>
                    <h3 class="card-title">
                    </h3>


                </div>
                <div class="table-responsive">

                    <div class="card-body">

                        <!--begin::Table-->
                        <table class="table table-bordered text-nowrap w-100" id="dataTable">

                            <thead>
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="min-w-25px">
                                        <input type="checkbox" id="select-all">
                                    </th>
                                    <th class="min-w-25px">#</th>
                                    <th class="min-w-50px rounded-end">{{ trns('vendor') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('user name') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('lodge') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('room_num') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('total nights') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('process') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('total price') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('guest') }}</th>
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
                        <p>{{ trns('are_you_sure_you_want_to_delete_this_obj') }} <span id="title"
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
                        <h5 class="modal-title" id="example-Modal3">{{ trns('object_details') }}</h5>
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
                        <p>{{ trns('are_you_sure_you_want_to_delete_selected_items') }}</p>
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
                        <p>{{ trns('are_you_sure_you_want_to_update_selected_items') }}</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ trns('cancel') }}</button>
                        <button type="button" class="btn btn-send"
                            id="confirm-update-btn">{{ trns('update') }}</button>
                    </div>
                </div>
            </div>
        </div>


        {{--        show  details modal --}}


        <!-- Modal HTML -->
        <div class="modal fade w-100" id="exampleModal" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalLabel">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ trns('reservation_details') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                    </div>
                    <div class="modal-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">{{ trns('room number') }}</th>
                                    <th scope="col">{{ trns('total nights') }}</th>
                                    <th scope="col">{{ trns('total price ') }}</th>
                                    <th scope="col">{{ trns('guests') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="roomNum"> </td>
                                    <td id="totalnightsmodal"> </td>
                                    <td id="totalPrice"> </td>
                                    <td id="guests"> </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
        {{--        show  details modal --}}
        <!-- delete selected  Modal -->

    </div>
    @include('admin/layouts/myAjaxHelper')

@endsection
@section('ajaxCalls')
    <script>
        var columns = [{
                data: 'checkbox',
                name: 'checkbox',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `<input type="checkbox" class="delete-checkbox" value="${row.id}">`;
                }
            },
            {
                data: 'id',
                name: 'id'
            },
            {
                data: 'vendor',
                name: 'vendor'
            },
            {
                data: 'user_id',
                name: 'user_id'
            },
            {
                data: 'lodge',
                name: 'lodge'
            },
            {
                data: 'room_num',
                name: 'room_num'
            },
            {
                data: 'total_nights',
                name: 'total_nights'
            },
            {
                data: 'process',
                name: 'process'
            },
            {
                data: 'total_price',
                name: 'total_price'
            },
            {
                data: 'guest',
                name: 'guest'
            },
            {
                data: 'actions',
                name: 'actions'
            },
        ];


        var table = $('#dataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route($route . '.index') }}',
            columns: columns,
            language: {
                "sProcessing": "{{ trns('processing...') }}",
                "sLengthMenu": "{{ trns('show') }} _MENU_ {{ trns('records') }}",
                "sZeroRecords": "{{ trns('no_records_found') }}",
                "sInfo": "{{ trns('showing') }} _START_ {{ trns('to') }} _END_ {{ trns('of') }} _TOTAL_ {{ trns('records') }}",
                "sInfoEmpty": "{{ trns('showing') }} 0 {{ trns('to') }} 0 {{ trns('of') }} 0 {{ trns('records') }}",
                "sInfoFiltered": "({{ trns('filtered_from') }} _MAX_ {{ trns('total_records') }})",
                "sSearch": "{{ trns('search') }} :    ",
                "oPaginate": {
                    "sPrevious": "{{ trns('previous') }}",
                    "sNext": "{{ trns('next') }}",
                }
            }
        });

        $(document).on("change", "#selectVendor", function() {
            let vendorName = $(this).find("option:selected").val();
            let table = $('#dataTable').DataTable();

            if (vendorName === "show all") {
                table.columns().search('');
                table.ajax.reload();
            } else {
                table.column(2).search(vendorName).draw();
            }
        });
    </script>


    <script>
        // $(document).on("change", "#statusSelection", function() {
        //     let status = $(this).val();
        //     let table = $('#dataTable').DataTable();
        //
        //     table.rows().every(function() {
        //         var row = this.node();
        //         var checkbox = $(row).find('.statusBtn');
        //         var shouldShow = false;
        //
        //         if (status === 'show all') shouldShow = true;
        //         else if (status === 'active') shouldShow = checkbox.is(':checked');
        //         else if (status === 'inactive') shouldShow = !checkbox.is(':checked');
        //
        //         $(row).toggle(shouldShow);
        //     });
        // });

        function debounce(func, wait = 300) {
            let timeout;
            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), wait);
            };
        }

        $(document).on("input", "#totalNights", debounce(function() {
            let number = $(this).val().trim();
            let table = $('#dataTable').DataTable();

            if (number === "") {
                table.column(6).search('').draw(); // clear filter
            } else {
                table.column(6).search("^" + number + "$", true, false).draw(); // exact match
            }
        }, 300));



        $(document).on("change", "#PlaceSelection", function() {
            let place = $(this).find("option:selected").text().trim();
            let table = $('#dataTable').DataTable();

            if (place === "show all") {
                table.columns().search('');
                table.ajax.reload();
            } else {
                table.column(5).search(place).draw();
            }
        });
    </script>


    <script>
        $(document).ready(function() {
            $(document).on('click', '.open-modal-btn', function() {
                var id = $(this).data('id');
                var roomNum = $(this).data('roomnum');
                var totalnightsmodal = $(this).data('totalnightsmodal');
                var totalPrice = $(this).data('totalprice');
                var guests = $(this).data('guests');

                $('#exampleModal .modal-title').text();
                $('#roomNum').text(roomNum);
                $('#totalnightsmodal').text(totalnightsmodal);
                $('#totalPrice').text(totalPrice);
                $('#guests').text(guests);

                $('#exampleModal').modal('show');
            });
        });
    </script>

    <script>
        $('#selectVendor').select2({


        });
    </script>
@endsection
