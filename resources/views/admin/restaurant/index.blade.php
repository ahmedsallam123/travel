@extends('admin.layouts.master')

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
                    <div class="row w-50">

                        <div class="col-4">
                            <label for="vendorSelection"> {{ trns('filter by vendor') }}</label>
                            <select class="form-control  " name="vendor_id" id="selectVendor">
                                <option value="show_all" selected>{{ trns('show_all') }}</option>
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor }}">{{ $vendor }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-4">
                            <label for="vendorSelection"> {{ trns('filter by category') }}</label>
                            <select class="form-control  " id="categorySelection">
                                <option value="show all" selected>{{ trns('show_all') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-4">
                            <label for="vendorSelection"> {{ trns('filter by status') }}</label>
                            <select class="form-control  " id="statusSelection">
                                <option value="show_all" selected>{{ trns('show_all') }}</option>
                                <option value="active">{{ trns('active') }}</option>
                                <option value="inactive">{{ trns('inactive') }}</option>
                            </select>
                        </div>

                    </div>
                    <h3 class="card-title"></h3>


                    <div class="">
                        @can('create_restaurant')
                            <button class="btn ml-2 btn-primary btn-icon text-white addBtn">
                                <span style="font-size: 16px">
                                    <i class="fe fe-plus"></i>
                                </span>
                            </button>
                        @endcan
                        @can('delete_restaurant')
                            <button class="btn ms-2 btn-danger btn-icon text-white" id="bulk-delete">
                                <span style="font-size: 16px"><i class="fe fe-trash"></i></span>
                            </button>
                        @endcan
                        @can('update_restaurant')
                            <button class="btn btn-secondary btn-icon text-white" id="bulk-update">
                                <span style="font-size: 16px"><i class="fa fa-edit"></i></span>
                            </button>
                        @endcan
                    </div>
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
                                    <th class="min-w-50px rounded-end">{{ trns('name') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('vendor ') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('category') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('vat') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('about') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('rule') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('has_menu') }}</th>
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


        <!-- delete selected  Modal -->


        <!-- delete selected  Modal -->


        <div class="modal fade" id="dynamicModal" tabindex="-1" aria-labelledby="dynamicModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle">{{ trns("Modal_Title") }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="ruleContent">
                        <div id="textModel">
                            {{--                            the content fof rule in shaa alaah --}}
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>


    </div>
    @include('admin.layouts.myAjaxHelper')
    
@endsection
@section('ajaxCalls')
    <script>
        $(document).on('click', '.ruleModel', function() {
            let rule = $(this).data('rule');
            $("#textModel").html(rule);
        });
    </script>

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
                data: 'name',
                name: 'name'
            },
            {
                data: 'vendor_id',
                name: 'vendor_id'
            },
            {
                data: 'restaurant_category_id',
                name: 'restaurant_category_id'
            },
            {
                data: 'vat',
                name: 'vat'
            },
            {
                data: 'about',
                name: 'about'
            },
            {
                data: 'rule',
                name: 'rule'
            },
            {
                data: 'has_menu',
                name: 'has_menu'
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
            },
        ]
        showData('{{ route($route . '.index') }}', columns, function(d) {
            d.statusSelection = $('#statusSelection').val();
            d.selectVendor = $('#selectVendor').val();
            d.categorySelection = $('#categorySelection').val();
        });

        $(document).on("change", "#statusSelection, #selectVendor, #categorySelection", function() {
            $('#dataTable').DataTable().ajax.reload();
        });

        // Delete Using Ajax
        deleteScript('{{ route($route . '.destroy', ':id') }}');
        deleteSelected('{{ route($route . '.deleteSelected') }}');

        updateColumnSelected('{{ route($route . '.updateColumnSelected') }}');


        // Add Using Ajax
        showAddModal('{{ route($route . '.create') }}', '{{ trns('create_restaurant') }}');
        addScript();
        // Add Using Ajax
        showEditModal('{{ route($route . '.edit', ':id') }}', '{{ trns('update_restaurant') }}');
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
        $('#statusSelection,#categorySelection,#selectVendor').select2({});
    </script>
@endsection
