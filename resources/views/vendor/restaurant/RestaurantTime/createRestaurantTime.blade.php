{{--kariem here is the hours management of the restaurant--}}
<div class="modal-body">
    <form id="addFormBusTime" class="addFormBusTime" method="POST" enctype="multipart/form-data"
        action="{{ $storeRoute }}">
        @csrf

        @php
            $weekDays = ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
            $dds = 0;
           @endphp
        <input type="hidden" name="restaurant_id" value="{{ $restaurantId }}">

        <div id="bus_times_container">

            @forelse($restaurantHours as $restaurantHour)

                {{$weekDays[$dds]}} :
                {{$dds += 1}}
                <hr />
                <div class="bus-time-row row">
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('from') }}</label>
                            <input type="time" class="form-control" name="from[]" value="{{ $restaurantHour->from }}"
                                required>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('to') }}</label>
                            <input type="time" class="form-control" name="to[]" value="{{ $restaurantHour->to }}" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('fromDay') }}</label>
                            <select class="form-control" name="fromDay[]" required>
                                @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                    <option value="{{ $day }}" @if ($restaurantHour->fromDay == $day) selected @endif>
                                        {{ trns($day) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('toDay') }}</label>
                            <select class="form-control" name="toDay[]" required>
                                @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                    <option value="{{ $day }}" @if ($restaurantHour->toDay == $day) selected @endif>
                                        {{ trns($day) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    @if(!$loop->first)
                        <div class="col-1">
                            <button type="button" class="btn btn-danger mt-5 removeColor">
                                <i class="fe fe-trash"></i>
                            </button>
                        </div>
                    @endif
                </div>
                <p class="text-muted small mt-1 mb-2 schedule-summary">
                    <i class="fe fe-clock"></i>
                    {{ trns('The restaurant will open at') }} <span
                        class="summary-fromDay"><strong>{{ trns($restaurantHour->fromDay) }}</strong></span>
                    {{ trns('at') }} <span class="summary-from"><strong>{{ $restaurantHour->from }}</strong></span>
                    {{ trns('and close at') }} <span
                        class="summary-toDay"><strong>{{ trns($restaurantHour->toDay) }}</strong></span> {{ trns('at') }}
                    <span class="summary-to"><strong>{{ $restaurantHour->to }}</strong></span>
                </p>
            @empty
                <div class="bus-time-row row">
                    <div class="col-3">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('from_time') }}</label>
                            <input type="time" class="form-control" name="from[]" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('to_time') }}</label>
                            <input type="time" class="form-control" name="to[]" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('fromDay') }}</label>
                            <select class="form-control" name="fromDay[]" required>
                                <option value="" selected>{{ trns('- day -') }}</option>
                                @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                    <option value="{{ $day }}">{{ trns($day) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label class="form-control-label">{{ trns('toDay') }}</label>
                            <select class="form-control" name="toDay[]" required>
                                <option value="" selected>{{ trns('- day -') }}</option>
                                @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                    <option value="{{ $day }}">{{ trns($day) }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-1 mb-2 w-100 schedule-summary">
                    <i class="fe fe-clock"></i>
                    {{ trns('The restaurant will open at') }} <span class="summary-fromDay">--</span> {{ trns('at') }} <span class="summary-from">--</span>
                    {{ trns('and close at') }} <span class="summary-toDay">--</span> {{ trns('at') }} <span class="summary-to">--</span>
                </p>
            @endforelse
        </div>

        <div class="d-flex justify-content-end mb-3">
            <button type="button" class="btn btn-success" id="add">
                <i class="fe fe-plus"></i> {{ trns('Add') }}
            </button>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary addSaveBtn">{{ trns('save') }}</button>
        </div>
    </form>
</div>






<script>
    $(document).ready(function () {
        initializeSelect2();
        let counter = $(".bus-time-row").length;
        const translatedDays = {!! json_encode([
            'Saturday' => trns('Saturday'),
            'Sunday' => trns('Sunday'),
            'Monday' => trns('Monday'),
            'Tuesday' => trns('Tuesday'),
            'Wednesday' => trns('Wednesday'),
            'Thursday' => trns('Thursday'),
            'Friday' => trns('Friday'),
        ]) !!};

        function getTranslatedDay(dayValue) {
            return translatedDays[dayValue] || dayValue || '--';
        }



                // <!-- test upload -->

                //         <!-- test upload -->


        // Helper: update the summary <p> that follows a given .bus-time-row
        function updateSummaryFor($row) {
            var $summary = $row.next('.schedule-summary');
            if (!$summary.length) return;
            var fromDay = getTranslatedDay($row.find('select[name="fromDay[]"]').val());
            var toDay = getTranslatedDay($row.find('select[name="toDay[]"]').val());
            var from = $row.find('input[name="from[]"]').val() || '--';
            var to = $row.find('input[name="to[]"]').val() || '--';
            $summary.find('.summary-fromDay').text(fromDay);
            $summary.find('.summary-from').text(from);
            $summary.find('.summary-toDay').text(toDay);
            $summary.find('.summary-to').text(to);
        }

        // Bind listeners to already-rendered rows (existing DB records)
        $('.bus-time-row').each(function () {
            var $row = $(this);
            $row.find('select[name="fromDay[]"], select[name="toDay[]"], input[name="from[]"], input[name="to[]"]')
                .on('change input', function () { updateSummaryFor($row); });
        });

        if (counter === 0) {
            addNewRow();
        }

        $('#add').on('click', function () {
            if (counter < 6) {
                addNewRow();
            } else {
                alert("You can only add up to 7 time slots.");
            }
        });

        let count = @json($dds);
        // Function to add a new row
        function addNewRow() {
            counter += 1;

            let week = @json($weekDays);
            let newRow = `

                <div class="bus-time-row row">
                ${week[count]}
                <hr/>

                <div class="col-3">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('from_time') }}</label>
                        <input type="time" onclick="showPicker(this)" class="form-control" name="from[]" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('to_time') }}</label>
                        <input type="time" onclick="showPicker(this)" class="form-control" name="to[]" required>
                    </div>
                </div>
                <div class="col-2">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('fromDay') }}</label>
                        <select class="form-control" name="fromDay[]" required>
                            <option value="" selected>{{ trns('- day -') }}</option>
                            @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                <option value="{{ $day }}">{{ trns($day) }}</option>
                            @endforeach
                    </select>
                </div>
            </div>


    <div class="col-2">
        <div class="form-group">
            <label class="form-control-label">{{ trns('toDay') }}</label>
                        <select class="form-control" name="toDay[]" required>
                            <option value="" selected>{{ trns('- day -') }}</option>
                            @foreach(['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                <option value="{{ $day }}">{{ trns($day) }}</option>
                            @endforeach
            </select>
        </div>
    </div>
    <div class="col-1">
        <button type="button" class="btn btn-danger mt-5 removeColor">
            <i class="fe fe-trash"></i>
        </button>
    </div>
</div>
<p class="text-muted small mt-1 mb-2 w-100 schedule-summary">
    <i class="fe fe-clock"></i>
    {{ trns('The restaurant will open at') }} <span class="summary-fromDay">--</span> {{ trns('at') }} <span class="summary-from">--</span>
    {{ trns('and close at') }} <span class="summary-toDay">--</span> {{ trns('at') }} <span class="summary-to">--</span>
</p>`;

            $('#bus_times_container').append(newRow);
            initializeSelect2();
            count++;

            // Bind listeners to the newly added row using the shared helper
            var $lastRow = $('#bus_times_container .bus-time-row').last();
            $lastRow.find('select[name="fromDay[]"], select[name="toDay[]"], input[name="from[]"], input[name="to[]"]').on('change input', function () {
                updateSummaryFor($lastRow);
            });
        }

        // Remove row & decrease counter
        $(document).on('click', '.removeColor', function () {
            var $row = $(this).closest('.bus-time-row');
            var $summary = $row.next('.schedule-summary');
            if ($summary.length) {
                $summary.remove();
            }
            $row.remove();
            counter -= 1;
        });

        function initializeSelect2() {
            // $('select').select2({ dropdownParent: $('#editOrCreate2 .modal-content') });
        }
    });
</script>





<script>
    $(document).ready(function () {
        $("#addFormBusTime").on("submit", function (e) {
            e.preventDefault();
            var formData = new FormData(this);
            var url = $(this).attr('action');

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token for security
                },
                beforeSend: function () {
                    $('#addSaveBtn').html(`
                        <span class="spinner-border spinner-border-sm mr-2"></span>
                        <span style="margin-left: 4px;">{{ trns('loading...') }}</span>`
                    ).attr('disabled', true);
                },
                success: function (response) {
                    $('#addButton').html(`{{ trns('add') }}`).attr('disabled', false);

                    if (response.status == 200) {
                        toastr.success('{{ trns('added_successfully') }}');

                        $('#addFormBusTime').closest('.modal').modal('hide');
                        $("#addFormBusTime")[0].reset();

                    } else {
                        toastr.error('{{ trns('something_went_wrong') }}');
                    }
                },
                error: function (xhr) {
                    $('#addButton').html(`{{ trns('add') }}`).attr('disabled', false);

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            toastr.error(value[0], '{{ trns('error') }}'); // Display validation errors
                        });
                    } else {
                        toastr.error('{{ trns('something_went_wrong') }}');
                    }
                }
            });
        });
    });
</script>





{{--kariem here is the hours management of the restaurant--}}
