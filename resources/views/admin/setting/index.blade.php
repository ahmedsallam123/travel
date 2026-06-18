@extends('admin/layouts/master')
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
                        <div class="col-4">
                            <div class="form-group">
                                <label for="canCancel" class="form-control-label">{{ trns('can cancel') }}</label>
                                <input type="number" class="form-control" placeholder="Days can cancel in" name="canCancel"
                                    id="canCancel" min="1"
                                    value="{{ old('canCancel', $settings['canCancel'] ?? '') }}">
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label for="loyalty" class="form-control-label">{{ trns('loyalty') }}</label>
                                <input type="number" class="form-control" min="1" name="loyalty_points"
                                    id="loyalty" value="{{ $settings['loyalty_points'] ?? '' }}">
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label for="point_value" class="form-control-label">{{ trns('point_value') }}</label>
                                <input type="number" class="form-control" min="1" name="point_value"
                                    id="point_value" value="{{ $settings['point_value'] ?? '' }}">
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="form-group">
                                <label for="double_trip_discount"
                                    class="form-control-label">{{ trns('double_trip_discount') }}</label>
                                <input type="number" class="form-control" min="1" name="double_trip_discount"
                                    id="double_trip_discount" value="{{ $settings['double_trip_discount'] ?? '' }}">
                            </div>
                        </div>

                        <div class="col-4">
                            <label class="labels">{{ trns('development_mode') }}</label>
                            <select class="form-control" name="development_mode">
                                <option value="true" @if (isset($settings['development_mode']) && $settings['development_mode'] == true) selected @endif>
                                    {{ trns('yes') }}</option>
                                <option value="false" @if (isset($settings['development_mode']) && $settings['development_mode'] == false) selected @endif>
                                    {{ trns('no') }}</option>
                            </select>
                        </div>
                        <div class=" col-md">
                            <label class="labels">{{ trns('app_mentainance') }}</label>
                            <select class="form-control" name="app_mentainance">
                                <option value="true"
                                    {{ isset($settings['app_mentainance']) && $settings['app_mentainance'] == true ? 'selected' : '' }}>
                                    {{ trns('yes') }}</option>
                                <option value="false"
                                    {{ isset($settings['app_mentainance']) && $settings['app_mentainance'] == false ? 'selected' : '' }}>
                                    {{ trns('no') }}</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="labels">{{ trns('android_app_version') }}</label>
                            <input type="text" class="form-control" name="android_app_version"
                                value="{{ isset($settings['android_app_version']) ? $settings['android_app_version'] : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="labels">{{ trns('ios_app_version') }}</label>
                            <input type="text" class="form-control" name="ios_app_version"
                                value="{{ isset($settings['ios_app_version']) ? $settings['ios_app_version'] : '' }}">
                        </div>


                        <div class="col-6">
                            <div class="form-group">
                                <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                                <input type="file" class="dropify" name="logo" id="logo"
                                    data-default-file="{{ getFile($logo) }}">
                            </div>
                        </div>

                        <!-- <div class="col-6">
                            <div class="form-group">
                                <label for="loader" class="form-control-label">{{ trns('loader') }}</label>
                                <input type="file" class="dropify" name="loader" id="loader"
                                    data-default-file="{{ getFile($loader) }}">
                            </div>
                        </div> -->

                        <div class="col-6">
                            <div class="form-group">
                                <label for="fav_icon" class="form-control-label">{{ trns('fav icon') }}</label>
                                <input type="file" class="dropify" name="fav_icon" id="fav_icon"
                                    data-default-file="{{ getFile($fav_icon) }}">
                            </div>
                        </div>



                        <div class="col-12 m-3 p-3">
                            <button type="button" id="CreateModule"
                                class="btn btn-primary">{{ trns('add_vat') }}</button>
                            <div class="moduleDiv row m-3 p-2">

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
        $(document).ready(function() {
            // Initialize dropify for file inputs
            $('.dropify').dropify({
                messages: {
                    'default': 'Drag and drop a file here or click',
                    'replace': 'Drag and drop or click to replace',
                    'remove': 'Remove',
                    'error': 'Ooops, something wrong happened.'
                }
            });

            // Form submission
            $('#addForm').on('submit', function(event) {
                event.preventDefault();
                var formData = new FormData(this);

                $.ajax({
                    method: "POST",
                    url: "{{ route('setting.store') }}",
                    data: formData,
                    processData: false,
                    contentType: false,
                    cache: false,
                    beforeSend: function() {
                        $('#addButton').html('<i class="fas fa-spinner fa-spin"></i>').prop(
                            'disabled', true);
                    },
                    success: function(data) {
                        if (data.status == 200) {
                            toastr.success(data.message);

                            $('#addButton').html('{{ trns('update') }}').prop('disabled',
                                false);

                        }
                    },
                    error: function(xhr, status, error) {

                        var errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            toastr.error(value);
                        });

                        $('#addButton').html('{{ trns('update') }}').prop('disabled',
                            false);
                    }
                });
            });

        });
    </script>



    <script>
        $(document).ready(function() {
            let counter = 0;
            const maxModules = 5;

            $("#CreateModule").on("click", function() {
                if (counter < maxModules) {
                    $('.moduleDiv').append(`
                    <div class="col-6 mb-3">
                        <select class="form-control" name="vat_modules[${counter}][module_id]">
                            <option value="">Select Module</option>
                            @foreach ($modulesN as $module)
                    <option value="{{ $module->id }}">{{ $module->name }}</option>
                            @endforeach
                    </select>
                </div>
                <div class="col-6 mb-3">
                    <input class="form-control" placeholder="VAT for module" min="1"
                           name="vat_modules[${counter}][vat_value]" type="number" />
                        <span class="delete-module-btn" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            <i class="fas fa-times text-danger"></i>
                        </span>
                    </div>
                `);
                    counter++;
                    updateSelectOptions();


                    if (counter >= maxModules) {
                        $("#CreateModule").hide();
                    }
                }
            });

            $(document).on('click', '.delete-module-btn', function() {
                $(this).closest('.col-6').prev().remove();
                $(this).closest('.col-6').remove();
                counter--;
                $("#CreateModule").show();
            });

            @if (isset($settings['vat_modules']) && !empty($settings['vat_modules']))
                counter = {{ count($settings['vat_modules']) }};
                @foreach ($settings['vat_modules'] as $index => $module)

                    $('.moduleDiv').append(`
                    <div class="col-6 mb-3">
                        <select class="form-control" name="vat_modules[{{ $index }}][module_id]">
                            <option value="">Select Module</option>
                            @foreach ($modulesN as $m)
                                <option value="{{ $m->id }}" {{ $m->id == $module['module_id'] ? 'selected' : '' }}>
                                    {{ $m->name }}
                                </option>
                            @endforeach
                        </select>
        </div>
        <div class="col-6 mb-3">
            <input class="form-control" placeholder="VAT for module"
                   name="vat_modules[{{ $index }}][vat_value]" type="number"
                               value="{{ $module['vat_value'] ?? 0 }}" />
                        <span class="delete-module-btn" style="position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                            <i class="fas fa-times text-danger"></i>
                        </span>
                    </div>
                `);
                @endforeach

                if (counter >= maxModules) {
                    $("#CreateModule").hide();
                }
            @endif

            $(document).on('change', 'select[name^="vat_modules"]', function() {
                const selectedValues = [];

                $('select[name^="vat_modules"]').each(function() {
                    const val = $(this).val();
                    if (val) selectedValues.push(val);
                });

                $('select[name^="vat_modules"] option').prop('disabled', false);

                $('select[name^="vat_modules"] option').prop('disabled', false);

                $('select[name^="vat_modules"]').each(function() {
                    const currentVal = $(this).val();
                    const $select = $(this);
                    selectedValues.forEach(function(val) {
                        if (val !== currentVal) {
                            $select.find(`option[value="${val}"]`).prop('disabled', true);
                        }
                    });
                });
            });


            function updateSelectOptions() {
                const selectedValues = [];

                $('select[name^="vat_modules"]').each(function() {
                    const val = $(this).val();
                    if (val) selectedValues.push(val);
                });

                $('select[name^="vat_modules"] option').prop('disabled', false);

                $('select[name^="vat_modules"] option').prop('disabled', false);

                $('select[name^="vat_modules"]').each(function() {
                    const currentVal = $(this).val();
                    const $select = $(this);
                    selectedValues.forEach(function(val) {
                        if (val !== currentVal) {
                            $select.find(`option[value="${val}"]`).prop('disabled', true);
                        }
                    });
                });
            }

            updateSelectOptions();


            updateSelectOptions();

            $(document).on('change', 'select[name^="vat_modules"]', function() {
                updateSelectOptions();
            });

        });
    </script>
@endsection
