@extends('vendor.layouts.master')

@section('title')
    {{ config()->get('app.name') }} | {{ $bladeName }}
@endsection
@section('page_name')
    @if (app()->getLocale() == 'en')
        {{ $bladeName }}
    @else
        {{ $bladeName }}
    @endif
@endsection
@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="btn-warning-light"
                        style="font-size: 15px;
                                                        padding: 8px 20px;
                                                        border-radius: 5px;
                                                        background-color: #ffe7d6 !important;
                                                        color:#e0a01b !important;">
                        {{ $mypackage }}</h3>
                    <div class="">
                        @if ($availableOfferCount > 0)
                            <button class="btn btn-secondary btn-icon text-white addBtn">
                                <span>
                                    <i class="fe fe-plus"></i>
                                </span> {{ trns('add_new') }}
                            </button>
                        @else
                            <button class="btn btn-dark btn-icon text-white addBtn" disabled>
                                <span>
                                    {{ trns('maximum_reached_or_not_subscribed_to_package') }}
                                </span>
                            </button>
                        @endif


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
                                    <th class="min-w-25px">{{ trns('image') }}</th>
                                    <th class="min-w-25px">{{ trns('title') }}</th>
                                    <th class="min-w-25px">{{ trns('module_type') }}</th>
                                    <th class="min-w-25px">{{ trns('model_type') }}</th>
                                    <th class="min-w-25px">{{ trns('model_name') }}</th>
                                    <th class="min-w-25px">{{ trns('description') }}</th>
                                    
                                    <th class="min-w-25px">{{ trns('from') }}</th>
                                    <th class="min-w-25px">{{ trns('to') }}</th>
                                    <th class="min-w-25px">{{ trns('discount') }}</th>
                                    <th class="min-w-25px">{{ trns('status') }}</th>

                                    <th class="min-w-25px">{{ trns('on') }}</th>
                                    <th class="min-w-50px rounded-end">{{ trns('actions') }}</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>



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
                data: 'image',
                name: 'image'
            },
            {
                data: 'title',
                name: 'title'
            },
            {
                data:"module_type",
                name:"module_type"
            },
            {
                data:"model_type",
                name:"model_type"
            },
            {
                data:"model_name",
                name:"model_name"
            },
            {
                data: 'description',
                name: 'description'
            },
            {
                data: 'from',
                name: 'from'
            },
            {
                data: 'to',
                name: 'to'
            },
            {
                data: 'discount',
                name: 'discount'
            },
            {
                data: 'status',
                name: 'status'
            },{
                data: 'model_type_name',
                name: 'model_type_name'
            },
            {
                data: 'action',
                name: 'action',
                orderable: false,
                searchable: false
            },
        ]
        showData('{{ route($route . '.index') }}', columns);

        showAddModal('{{ route($route . '.create') }}', "{{ trns('add_new') }} {{ $bladeName }}");
        addScript();
        // Add Using Ajax
        showEditModal('{{ route($route . '.edit', ':id') }}', "{{ trns('update') }} {{ $bladeName }}");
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
@endsection
