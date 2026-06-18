<div class="modal-body modal-xl">
    <form id="addFormBusTime" class="addFormBusTime modal-xl" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <h1>{{ trns('Bus : ') }} {{ $bus->plate_number }}</h1>



        <!-- test upload -->
                 <!-- test upload -->

                         <!-- test upload -->

        <div id="bus_times_container">
            @forelse($busTimes as $busTime)
                <div class="bus-time-row row">
                    <div class="col-2">
                        <div class="form-group">
                            <label for="from_time" class="form-control-label">{{ trns('from_time') }}</label>
                            <input type="time" class="form-control" name="from_time[]"  value="{{ \Carbon\Carbon::parse($busTime->from_time)->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="to_time" class="form-control-label">{{ trns('to_time') }}</label>
                            <input type="time" class="form-control" name="to_time[]" value="{{ \Carbon\Carbon::parse($busTime->to_time)->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="from_day" class="form-control-label">{{ trns('from_day') }}</label>
                            <select class="form-control" name="from_day[]" required>
                                <option value="Saturday" @if ($busTime->from_day == 'Saturday') selected @endif>{{ trns('Saturday') }}</option>
                                <option value="Sunday" @if ($busTime->from_day == 'Sunday') selected @endif>{{ trns('Sunday') }}</option>
                                <option value="Monday" @if ($busTime->from_day == 'Monday') selected @endif>{{ trns('Monday') }}</option>
                                <option value="Tuesday" @if ($busTime->from_day == 'Tuesday') selected @endif>{{ trns('Tuesday') }}</option>
                                <option value="Wednesday" @if ($busTime->from_day == 'Wednesday') selected @endif>{{ trns('Wednesday') }}</option>
                                <option value="Thursday" @if ($busTime->from_day == 'Thursday') selected @endif>{{ trns('Thursday') }}</option>
                                <option value="Friday" @if ($busTime->from_day == 'Friday') selected @endif>{{ trns('Friday') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="to_day" class="form-control-label">{{ trns('to_day') }}</label>
                            <select class="form-control" name="to_day[]" required>
                                <option value="Saturday" @if ($busTime->to_day == 'Saturday') selected @endif>{{ trns('Saturday') }}</option>
                                <option value="Sunday" @if ($busTime->to_day == 'Sunday') selected @endif>{{ trns('Sunday') }}</option>
                                <option value="Monday" @if ($busTime->to_day == 'Monday') selected @endif>{{ trns('Monday') }}</option>
                                <option value="Tuesday" @if ($busTime->to_day == 'Tuesday') selected @endif>{{ trns('Tuesday') }}</option>
                                <option value="Wednesday" @if ($busTime->to_day == 'Wednesday') selected @endif>{{ trns('Wednesday') }}</option>
                                <option value="Thursday" @if ($busTime->to_day == 'Thursday') selected @endif>{{ trns('Thursday') }}</option>
                                <option value="Friday" @if ($busTime->to_day == 'Friday') selected @endif>{{ trns('Friday') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="price" class="form-control-label">{{ trns('price') }}</label>
                            <input type="text" class="form-control" name="price[]" value="{{$busTime->price}}" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="from_company_situation_id" class="form-control-label">{{ trns('from_station') }}</label>
                            <select class="form-control" name="from_company_situation_id[]">
                                @foreach($companyStations as $companyStation)
                                    <option value="{{$companyStation->id}}" @if($busTime->from_company_situation_id==$companyStation->id) selected @endif>
                                        {{ $companyStation->name }} - {{ $companyStation->location }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="to_company_situation_id" class="form-control-label">{{ trns('to_station') }}</label>
                            <select class="form-control" name="to_company_situation_id[]">
                                @foreach($companyStations as $companyStation)
                                    <option value="{{$companyStation->id}}" @if($busTime->to_company_situation_id==$companyStation->id) selected @endif>
                                        {{ $companyStation->name }} - {{ $companyStation->location }}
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
                <p class="text-muted small mt-1 mb-2 w-100 schedule-summary">
                    <i class="fe fe-map-pin"></i>
                    {{ trns('Departure from') }} <span class="summary-fromStation"><strong>{{ $busTime->fromCompanySituation->name ?? '--' }}</strong></span>
                    {{ trns('to') }} <span class="summary-toStation"><strong>{{ $busTime->toCompanySituation->name ?? '--' }}</strong></span>
                    <i class="fe fe-clock ms-2"></i>
                    {{ trns('at') }} <span class="summary-fromDay"><strong>{{ trns($busTime->from_day) }}</strong></span> <strong>{{ \Carbon\Carbon::parse($busTime->from_time)->format('H:i') }}</strong>
                    {{ trns('and arrival at') }} <span class="summary-toDay"><strong>{{ trns($busTime->to_day) }}</strong></span> <strong>{{ \Carbon\Carbon::parse($busTime->to_time)->format('H:i') }}</strong>
                </p>
            @empty
                <div class="bus-time-row row">
                    <div class="col-2">
                        <div class="form-group">
                            <label for="from_time" class="form-control-label">{{ trns('from_time') }}</label>
                            <input type="time" class="form-control" name="from_time[]" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="to_time" class="form-control-label">{{ trns('to_time') }}</label>
                            <input type="time" class="form-control" name="to_time[]" required>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="from_day" class="form-control-label">{{ trns('from_day') }}</label>
                            <select class="form-control" name="from_day[]" required>
                                <option value="" selected>{{ trns('- day -') }}</option>
                                <option value="Saturday">{{ trns('Saturday') }}</option>
                                <option value="Sunday">{{ trns('Sunday') }}</option>
                                <option value="Monday">{{ trns('Monday') }}</option>
                                <option value="Tuesday">{{ trns('Tuesday') }}</option>
                                <option value="Wednesday">{{ trns('Wednesday') }}</option>
                                <option value="Thursday">{{ trns('Thursday') }}</option>
                                <option value="Friday">{{ trns('Friday') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="to_day" class="form-control-label">{{ trns('to_day') }}</label>
                            <select class="form-control" name="to_day[]" required>
                                <option value="" selected>{{ trns('- day -') }}</option>
                                <option value="Saturday">{{ trns('Saturday') }}</option>
                                <option value="Sunday">{{ trns('Sunday') }}</option>
                                <option value="Monday">{{ trns('Monday') }}</option>
                                <option value="Tuesday">{{ trns('Tuesday') }}</option>
                                <option value="Wednesday">{{ trns('Wednesday') }}</option>
                                <option value="Thursday">{{ trns('Thursday') }}</option>
                                <option value="Friday">{{ trns('Friday') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-1">
                        <div class="form-group">
                            <label for="price" class="form-control-label">{{ trns('price') }}</label>
                            <input type="text" class="form-control" name="price[]" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="from_company_situation_id" class="form-control-label">{{ trns('from_station') }}</label>
                            <select class="form-control" name="from_company_situation_id[]">
                                <option value="" selected>{{ trns('-- select station --') }}</option>
                                @foreach($companyStations as $companyStation)
                                    <option value="{{$companyStation->id}}">{{ $companyStation->name }} - {{ $companyStation->location }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="to_company_situation_id" class="form-control-label">{{ trns('to_station') }}</label>
                            <select class="form-control" name="to_company_situation_id[]">
                                <option value="" selected>{{ trns('-- select station --') }}</option>
                                @foreach($companyStations as $companyStation)
                                    <option value="{{$companyStation->id}}">{{ $companyStation->name }} - {{ $companyStation->location }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <p class="text-muted small mt-1 mb-2 w-100 schedule-summary">
                    <i class="fe fe-map-pin"></i>
                    {{ trns('Departure from') }} <span class="summary-fromStation">--</span>
                    {{ trns('to') }} <span class="summary-toStation">--</span>
                    <i class="fe fe-clock ms-2"></i>
                    {{ trns('at') }} <span class="summary-fromDay">--</span> <span class="summary-from">--</span>
                    {{ trns('and arrival at') }} <span class="summary-toDay">--</span> <span class="summary-to">--</span>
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
            <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
        </div>
    </form>
</div>




<script>
    $(document).ready(function() {
        // Initialize dropify and select2
        $('.dropify').dropify();
        initializeSelect2();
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

            var fromDay = getTranslatedDay($row.find('select[name="from_day[]"]').val());
            var toDay = getTranslatedDay($row.find('select[name="to_day[]"]').val());
            var from = $row.find('input[name="from_time[]"]').val() || '--';
            var to = $row.find('input[name="to_time[]"]').val() || '--';
            var fromStation = $row.find('select[name="from_company_situation_id[]"] option:selected').text().split(' - ')[0] || '--';
            var toStation = $row.find('select[name="to_company_situation_id[]"] option:selected').text().split(' - ')[0] || '--';

            $summary.find('.summary-fromDay').text(fromDay);
            $summary.find('.summary-from').text(from);
            $summary.find('.summary-toDay').text(toDay);
            $summary.find('.summary-to').text(to);
            $summary.find('.summary-fromStation').text(fromStation);
            $summary.find('.summary-toStation').text(toStation);
        }

        $('.bus-time-row').each(function () {
            var $row = $(this);
            $row.find('select[name="from_day[]"], select[name="to_day[]"], input[name="from_time[]"], input[name="to_time[]"], select[name="from_company_situation_id[]"], select[name="to_company_situation_id[]"]')
                .on('change input', function () { updateSummaryFor($row); });
        });

        // Add new row
        $('#add').on('click', function() {
            let newRow = `
            <div class="bus-time-row row">
                <div class="col-2">
                    <div class="form-group">
                        <label for="from_time" class="form-control-label">{{ trns('from_time') }}</label>
                        <input type="time" class="form-control" name="from_time[]" required>
                    </div>
                </div>
                <div class="col-2">
                    <div class="form-group">
                        <label for="to_time" class="form-control-label">{{ trns('to_time') }}</label>
                        <input type="time" class="form-control" name="to_time[]" required>
                    </div>
                </div>
                <div class="col-1">
                    <div class="form-group">
                        <label for="from_day" class="form-control-label">{{ trns('from_day') }}</label>
                        <select class="form-control" name="from_day[]" required>
                            <option value="" selected>{{ trns('- day -') }}</option>
                            <option value="Saturday">{{ trns('Saturday') }}</option>
                            <option value="Sunday">{{ trns('Sunday') }}</option>
                            <option value="Monday">{{ trns('Monday') }}</option>
                            <option value="Tuesday">{{ trns('Tuesday') }}</option>
                            <option value="Wednesday">{{ trns('Wednesday') }}</option>
                            <option value="Thursday">{{ trns('Thursday') }}</option>
                            <option value="Friday">{{ trns('Friday') }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-1">
                    <div class="form-group">
                        <label for="to_day" class="form-control-label">{{ trns('to_day') }}</label>
                        <select class="form-control" name="to_day[]" required>
                            <option value="" selected>{{ trns('- day -') }}</option>
                            <option value="Saturday">{{ trns('Saturday') }}</option>
                            <option value="Sunday">{{ trns('Sunday') }}</option>
                            <option value="Monday">{{ trns('Monday') }}</option>
                            <option value="Tuesday">{{ trns('Tuesday') }}</option>
                            <option value="Wednesday">{{ trns('Wednesday') }}</option>
                            <option value="Thursday">{{ trns('Thursday') }}</option>
                            <option value="Friday">{{ trns('Friday') }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-1">
                    <div class="form-group">
                        <label for="price" class="form-control-label">{{ trns('price') }}</label>
                        <input type="text" class="form-control" name="price[]" required>
                    </div>
                </div>
                <div class="col-2">
                    <div class="form-group">
                        <label for="from_company_situation_id" class="form-control-label">{{ trns('from_station') }}</label>
                        <select class="form-control" name="from_company_situation_id[]">
                            <option value="" selected>{{ trns('-- select station --') }}</option>
                            @foreach($companyStations as $companyStation)
            <option value="{{$companyStation->id}}">{{ $companyStation->name }}</option>
                            @endforeach
            </select>
        </div>
    </div>
    <div class="col-2">
        <div class="form-group">
            <label for="to_company_situation_id" class="form-control-label">{{ trns('to_station') }}</label>
                        <select class="form-control" name="to_company_situation_id[]">
                            <option value="" selected>{{ trns('-- select station --') }}</option>
                            @foreach($companyStations as $companyStation)
            <option value="{{$companyStation->id}}">{{ $companyStation->name }} - {{ $companyStation->location }}</option>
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
                <i class="fe fe-map-pin"></i>
                {{ trns('Departure from') }} <span class="summary-fromStation">--</span>
                {{ trns('to') }} <span class="summary-toStation">--</span>
                <i class="fe fe-clock ms-2"></i>
                {{ trns('at') }} <span class="summary-fromDay">--</span> <span class="summary-from">--</span>
                {{ trns('and arrival at') }} <span class="summary-toDay">--</span> <span class="summary-to">--</span>
            </p>
        `;

            // Append the new row to the container
            $('#bus_times_container').append(newRow);
            var $lastRow = $('#bus_times_container .bus-time-row').last();
            $lastRow.find('select[name="from_day[]"], select[name="to_day[]"], input[name="from_time[]"], input[name="to_time[]"], select[name="from_company_situation_id[]"], select[name="to_company_situation_id[]"]')
                .on('change input', function () { updateSummaryFor($lastRow); });

            // Initialize select2 for the new row
            initializeSelect2();
        });

        // Remove row
        $(document).on('click', '.removeColor', function() {
            var $row = $(this).closest('.bus-time-row');
            var $summary = $row.next('.schedule-summary');
            if ($summary.length) {
                $summary.remove();
            }
            $row.remove();
        });

        // Function to initialize select2
        function initializeSelect2() {
            $('select').select2({
                dropdownParent: $('#editOrCreate2 .modal-content')
            });
        }
    });
</script>
