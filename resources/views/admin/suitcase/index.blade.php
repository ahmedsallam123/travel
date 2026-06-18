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
                    <div class="col-3 w-50">
                        <label for="statusSelection">{{ trns('filter by status') }}</label>
                        <select class="form-control m-2" id="statusSelection">
                            <option value="all" selected>{{ trns('show_all') }}</option>
                            <option value="accepted">{{ trns('accepted') }}</option>
                            <option value="rejected">{{ trns('rejected') }}</option>
                            <option value="pending">{{ trns('pending') }}</option>
                        </select>
                    </div>

                    <h3 class="card-title"></h3>
                    <div class="row">

                        <!-- @can('update_user')
                            <button class="btn btn-secondary btn-icon text-white" id="bulk-update">
                                <span style="font-size: 16px"><i class="fa fa-edit"></i></span>
                            </button>
                        @endcan -->
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <!--begin::Table-->
                        <table class="table table-bordered text-nowrap w-100" id="dataTable">
                            <thead>
                                <tr class="fw-bolder text-muted bg-light">
                                    <!-- <th class="min-w-25px">
                                        <input type="checkbox" id="select-all">
                                    </th> -->
                                    <th class="min-w-25px">#</th>
                                    <th class="min-w-25px">{{ trns('image') }}</th>
                                    <th class="min-w-25px">{{ trns('title') }}</th>
                                    <th class="min-w-25px">{{ trns('description') }}</th>
                                    <th class="min-w-25px">{{ trns('vendor') }}</th>
                                    <th class="min-w-25px">{{ trns('price') }}</th>
                                    <th class="min-w-25px">{{ trns('discount') }}</th>
                                    <th class="min-w-25px">{{ trns('night_count') }}</th>
                                    <th class="min-w-25px">{{ trns('Travel_Schedules') }}</th>
                                    <th class="min-w-25px">{{ trns('status') }}</th>
                                    {{-- <th class="min-w-50px rounded-end">{{ trns('actions') }}</th> --}}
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

        <!-- Travel_Schedule  Modal -->
        <div class="modal fade" id="TravelSchedule" tabindex="-1" role="dialog"
            aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConfirmModalLabel">{{ trns('Travel_Schedule') }}</h5>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>{{ trns('Travel_Schedule') }}</th>
                                    <th>{{ trns('subscriber_count') }}</th>
                                    <th>{{ trns('night_count') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Travel schedule data will be populated here -->
                                <td></td>
                                <td></td>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">{{ trns('cancel') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Travel_Schedule  Modal -->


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

        <!-- delete selected  Modal -->
    </div>
    @include('admin/layouts/myAjaxHelper')
    
@endsection
@section('ajaxCalls')
    <script>
        var columns = [
            // {
            //     data: 'checkbox',
            //     name: 'checkbox',
            //     orderable: false,
            //     searchable: false,
            //     render: function(data, type, row) {
            //         return `<input type="checkbox" class="delete-checkbox" value="${row.id}">`;
            //     }
            // },
            {
                data: 'id',
                name: 'id'
            },
            {
                data: 'image',
                name: 'image'
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data: 'description',
                name: 'description'
            },
            {
                data: 'vendor_id',
                name: 'vendor_id'
            },
            {
                data: 'price',
                name: 'price'
            },
            {
                data: 'discount',
                name: 'discount'
            },
            {
                data: 'night_count',
                name: 'night_count'
            },
            {
                data: 'Travel_Schedules',
                name: 'Travel_Schedules'
            },
            {
                data: 'status',
                name: 'status'
            },
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ]
        showData('{{ route($route . '.index') }}', columns);

        // Delete Using Ajax
        deleteScript('{{ route($route . '.destroy', ':id') }}');
        deleteSelected('{{ route($route . '.deleteSelected') }}');

        updateColumnSelected('{{ route($route . '.updateColumnSelected') }}');


        // Add Using Ajax
        showAddModal('{{ route($route . '.create') }}', '{{ trns('create_suitcase') }}');
        addScript();
        // Add Using Ajax
        showEditModal('{{ route($route . '.edit', ':id') }}', '{{ trns('update_suitcase') }}');
        editScript();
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
                            toastr.success('Success', "");
                        } else {
                            toastr.warning('Success', "");
                        }
                    } else {
                        toastr.error('Error', "");
                    }
                },
                error: function() {
                    toastr.error('Error', "{{ trns('something_went_wrong') }}");
                }
            });
        });
    </script>

    <script>
        $(document).on("change", "#statusSelection", function() {
            let selectedStatus = $(this).val();
            let table = $('#dataTable').DataTable();

            table.rows().every(function() {
                let row = this.node();
                let status = $(row).find('[data-status]').attr('data-status');
                let shouldShow = (selectedStatus === 'all' || status === selectedStatus);
                $(row).toggle(shouldShow);
            });
        });
    </script>


    <script>
        $(document).on('click', '.acceptBtn', function() {
            let ids = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '{{ route('suitcaseAccept') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'ids': ids,
                },
                success: function(data) {
                    if (data.status === 200) {
                        toastr.success('Success', "{{ trns('accepted') }}");
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        toastr.error('Error', "{{ trns('something_went_wrong') }}");
                    }
                },
                error: function() {
                    toastr.error('Error', "{{ trns('something_went_wrong') }}");
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.rejectBtn', function() {
            let ids = $(this).data('id');
            $.ajax({
                type: 'POST',
                url: '{{ route('suitcaseReject') }}',
                data: {
                    "_token": "{{ csrf_token() }}",
                    'ids': ids,
                },
                success: function(data) {
                    if (data.status === 200) {
                        toastr.success('Success', "{{ trns('rejected') }}");
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        toastr.error('Error', "{{ trns('something_went_wrong') }}");
                    }
                },
                error: function() {
                    toastr.error('Error', "{{ trns('something_went_wrong') }}");
                }
            });
        });
    </script>

    <script>
        $(document).on('click', '.TravelScheduleBtn', function() {
            let id = $(this).data('id');

            // إفراغ الجدول مؤقتًا أثناء التحميل
            $('#TravelSchedule tbody').html(
                `<tr><td colspan="3" class="text-center text-muted">جارٍ التحميل...</td></tr>`
            );

            $.ajax({
                type: 'GET',
                url: '{{ route('suitcaseTravelSchedule') }}',
                data: {
                    '_token': '{{ csrf_token() }}',
                    'id': id
                },
                success: function(data) {
                    if (data.status === 200) {
                        let rows = '';
                        let trips = data.data;

                        if (trips.length > 0) {
                            trips.forEach(function(trip) {
                                rows += `
                            <tr>
                                <td>${trip.from} </td>
                                <td>${trip.subscriber_count} </td>
                                <td>${trip.night_count} </td>
                            </tr>
                        `;
                            });
                        } else {
                            rows =
                                `<tr><td colspan="3" class="text-center text-muted">لا توجد مواعيد سفر</td></tr>`;
                        }

                        $('#TravelSchedule tbody').html(rows);

                        // فتح المودال بعد تحميل البيانات فقط
                        $('#TravelSchedule').modal('show');
                    } else {
                        toastr.error('حدث خطأ أثناء تحميل المواعيد');
                    }
                },
                error: function() {
                    toastr.error('حدث خطأ في الاتصال بالسيرفر');
                }
            });
        });
    </script>
@endsection
