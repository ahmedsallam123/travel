<div class="modal-body">
    <form id="addFormBusTime" class="addFormBusTime" method="POST" enctype="multipart/form-data" action="{{ $updateUrl }}">
        @csrf
        @method('PUT')
        <h1>{{ trns('Organization : ') }} {{ $organization->name }}</h1>

        <div id="bus_times_container">
            @forelse($times as $time)
                <div class="bus-time-row row">
                    <input  type="hidden" value="{{$time->id}}" name="id[]"/>
                    <div class="col-3">
                        <div class="form-group">
                            <label for="from_time" class="form-control-label">{{ trns('from_time') }}</label>
                            <input type="time" class="form-control" name="from_time[]"  value="{{ \Carbon\Carbon::parse($time->from)->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="form-group">
                            <label for="to_time" class="form-control-label">{{ trns('to_time') }}</label>
                            <input type="time" class="form-control" name="to_time[]" value="{{ \Carbon\Carbon::parse($time->to)->format('H:i') }}" required>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="from_day" class="form-control-label">{{ trns('from_day') }}</label>
                            <select class="form-control" name="from_day[]" required>
                                <option value="Saturday" @if ($time->fromDay == 'Saturday') selected @endif>{{ trns('Saturday') }}</option>
                                <option value="Sunday" @if ($time->fromDay == 'Sunday') selected @endif>{{ trns('Sunday') }}</option>
                                <option value="Monday" @if ($time->fromDay == 'Monday') selected @endif>{{ trns('Monday') }}</option>
                                <option value="Tuesday" @if ($time->fromDay == 'Tuesday') selected @endif>{{ trns('Tuesday') }}</option>
                                <option value="Wednesday" @if ($time->fromDay == 'Wednesday') selected @endif>{{ trns('Wednesday') }}</option>
                                <option value="Thursday" @if ($time->fromDay == 'Thursday') selected @endif>{{ trns('Thursday') }}</option>
                                <option value="Friday" @if ($time->fromDay == 'Friday') selected @endif>{{ trns('Friday') }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-2">
                        <div class="form-group">
                            <label for="to_day" class="form-control-label">{{ trns('to_day') }}</label>
                            <select class="form-control" name="to_day[]" required>
                                <option value="Saturday" @if ($time->toDay == 'Saturday') selected @endif>{{ trns('Saturday') }}</option>
                                <option value="Sunday" @if ($time->toDay == 'Sunday') selected @endif>{{ trns('Sunday') }}</option>
                                <option value="Monday" @if ($time->toDay == 'Monday') selected @endif>{{ trns('Monday') }}</option>
                                <option value="Tuesday" @if ($time->toDay == 'Tuesday') selected @endif>{{ trns('Tuesday') }}</option>
                                <option value="Wednesday" @if ($time->toDay == 'Wednesday') selected @endif>{{ trns('Wednesday') }}</option>
                                <option value="Thursday" @if ($time->toDay == 'Thursday') selected @endif>{{ trns('Thursday') }}</option>
                                <option value="Friday" @if ($time->toDay == 'Friday') selected @endif>{{ trns('Friday') }}</option>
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

{{--                    <div class="col-2">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="from_company_situation_id" class="form-control-label">{{ trns('from_station') }}</label>--}}
{{--                            <select class="form-control" name="from_company_situation_id[]">--}}
{{--                                <option value="" selected>{{ trns('-- select station --') }}</option>--}}
{{--                                @foreach($companyStations as $companyStation)--}}
{{--                                    <option value="{{$companyStation->id}}">{{ $companyStation->name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-2">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="to_company_situation_id" class="form-control-label">{{ trns('to_station') }}</label>--}}
{{--                            <select class="form-control" name="to_company_situation_id[]">--}}
{{--                                <option value="" selected>{{ trns('-- select station --') }}</option>--}}
{{--                                @foreach($companyStations as $companyStation)--}}
{{--                                    <option value="{{$companyStation->id}}">{{ $companyStation->name }}</option>--}}
{{--                                @endforeach--}}
{{--                            </select>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                </div>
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

        // Add new row
        $('#add').on('click', function() {
            let newRow = `
            <div class="bus-time-row row">
                <div class="col-3">
                    <div class="form-group">
                        <label for="from_time" class="form-control-label">{{ trns('from_time') }}</label>
                        <input type="time" class="form-control" name="from_time[]" required>
                    </div>
                </div>
                <div class="col-3">
                    <div class="form-group">
                        <label for="to_time" class="form-control-label">{{ trns('to_time') }}</label>
                        <input type="time" class="form-control" name="to_time[]" required>
                    </div>
                </div>
                <div class="col-2">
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
                <div class="col-2">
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
                    <button type="button" class="btn btn-danger mt-5 removeColor">
                        <i class="fe fe-trash"></i>
                    </button>
                </div>
            </div>
        `;

            // Append the new row to the container
            $('#bus_times_container').append(newRow);

            // Initialize select2 for the new row
            initializeSelect2();
        });

        // Remove row
        $(document).on('click', '.removeColor', function() {
            $(this).closest('.bus-time-row').remove();
        });

        // Function to initialize select2
        function initializeSelect2() {
            $('select').select2({
                dropdownParent: $('#editOrCreate2 .modal-content')
            });
        }
    });
</script>
