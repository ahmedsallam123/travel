@extends('vendor/layouts/master')
@section('title')
    {{ config()->get('app.name') ?? '' }} | {{ trns('settings') }}
@endsection
@section('page_name')
    {{ trns('settings') }}
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <div class="row">
                <form id="addForm" class="addForm" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                                <input type="file" class="dropify" name="logo" id="logo"
                                       data-default-file="{{  getFile($logo) }}">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="loader" class="form-control-label">{{ trns('loader') }}</label>
                                <input type="file" class="dropify" name="loader" id="loader"
                                       data-default-file="{{ getFile($loader) }}">

                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="fav_icon" class="form-control-label">{{ trns('fav icon') }}</label>
                                <input type="file" class="dropify" name="fav_icon" id="fav_icon"
                                       data-default-file="{{getFile($fav_icon) }}">
                            </div>
                        </div>


                        <div class="col-12">
                            <div class="modal-footer">

                                <button type="submit" class="btn btn-primary"
                                        id="addButton">{{ trns('update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection



@section('ajaxCalls')
    <script>
        $(document).ready(function () {
            $('.dropify').dropify({});

            // Form submission
            $('#addForm').on('submit', function (event) {
                event.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    method: "POST",
                    url: "{{ route('vendorSettingStore') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function () {
                        $('#addButton').html('<i class="fas fa-spinner fa-spin"></i>').prop('disabled', true);
                    },
                    success: function (data) {
                        if (data.status == 200) {
                            toastr.success(data.message);
                            // Reload the page to show updated settings
                            $('#addButton').html('{{ trns('update') }}').prop('disabled', false);

                        }
                    },
                    error: function (xhr, status, error) {
                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            toastr.error(value);
                        });
                    }
                });
            });

        });
    </script>

@endsection
