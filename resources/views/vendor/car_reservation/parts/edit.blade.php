<form id="editForm" class="editForm" method="POST" action="{{ $updateRoute }}">
    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('user') }}</label>
                <select name="user_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ $obj->user_id == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('car') }}</label>
                <select name="car_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}" {{ $obj->car_id == $car->id ? 'selected' : '' }}>
                            {{ $car->code }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('driver') }}</label>
                <select name="driver_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($drivers as $driver)
                        <option value="{{ $driver->id }}" {{ $obj->driver_id == $driver->id ? 'selected' : '' }}>
                            {{ $driver->driver_name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('from_city') }}</label>
                <select name="from_city_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ $obj->from_city_id == $city->id ? 'selected' : '' }}>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('to_city') }}</label>
                <select name="to_city_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($cities as $city)
                        <option value="{{ $city->id }}" {{ $obj->to_city_id == $city->id ? 'selected' : '' }}>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('pickup_date') }}</label>
                <input type="date" name="pickup_date" class="form-control"
                    value="{{ $obj->pickup_date ? \Carbon\Carbon::parse($obj->pickup_date)->format('Y-m-d') : '' }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('return_date') }}</label>
                <input type="date" name="return_date" class="form-control"
                    value="{{ $obj->return_date ? \Carbon\Carbon::parse($obj->return_date)->format('Y-m-d') : '' }}">
            </div>
        </div>

        <div class="col-12 mb-2">
            <button type="button" id="btn-pickup" class="btn btn-success">
                {{ trns('pickup_location') }}
            </button>
            <button type="button" id="btn-dropoff" class="btn btn-outline-danger">
                {{ trns('return_location') }}
            </button>
        </div>

        <div class="col-12">
            <div id="map" style="height: 400px; width: 100%;"></div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('pickup_location') }}</label>
                <input type="text" class="form-control" name="pickup_location" id="pickup_location"
                    value="{{ $obj->pickup_location }}" readonly>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('return_location') }}</label>
                <input type="text" class="form-control" name="return_location" id="return_location"
                    value="{{ $obj->return_location }}" readonly>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('passengers_count') }}</label>
                <input type="number" name="passengers_count" class="form-control"
                    value="{{ $obj->passengers_count }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('price') }}</label>
                <input type="number" step="0.01" name="price" id="input_price" class="form-control"
                    value="{{ $obj->price }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('discount') }}</label>
                <input type="number" step="0.01" name="discount" id="input_discount" class="form-control"
                    value="{{ $obj->discount }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('vat') }}</label>
                <input type="number" step="0.01" name="vat" id="input_vat" class="form-control"
                    value="{{ $obj->vat }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('total_price') }}</label>
                <input type="number" step="0.01" name="total_price" id="input_total_price" class="form-control"
                    value="{{ $obj->total_price }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('days_count') }}</label>
                <input type="number" name="days_count" class="form-control"
                    value="{{ $obj->days_count }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('status') }}</label>
                <select name="status" class="form-control select2">
                    <option value="0" {{ $obj->status == 0 ? 'selected' : '' }}>Pending</option>
                    <option value="1" {{ $obj->status == 1 ? 'selected' : '' }}>Confirmed</option>
                    <option value="2" {{ $obj->status == 2 ? 'selected' : '' }}>Completed</option>
                    <option value="3" {{ $obj->status == 3 ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
            {{ trns('close') }}
        </button>
        <button type="submit" class="btn btn-primary">
            {{ trns('save') }}
        </button>
    </div>
</form>

<script>
    $('.select2').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuTilAfnGfkZtIx0T3qf-eOmWZ_N2LpoY&callback=initMap">
</script>

<script>
    function initMap() {
        var defaultLocation = { lat: 24.7136, lng: 46.6753 };

        // Parse existing pickup location if available
        var pickupVal = $('#pickup_location').val();
        var pickupCoords = defaultLocation;
        if (pickupVal) {
            var parts = pickupVal.split(',');
            if (parts.length === 2) {
                pickupCoords = { lat: parseFloat(parts[0]), lng: parseFloat(parts[1]) };
            }
        }

        // Parse existing return/dropoff location if available
        var returnVal = $('#return_location').val();
        var dropoffCoords = defaultLocation;
        if (returnVal) {
            var parts = returnVal.split(',');
            if (parts.length === 2) {
                dropoffCoords = { lat: parseFloat(parts[0]), lng: parseFloat(parts[1]) };
            }
        }

        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 10,
            center: pickupCoords
        });

        var pickupMarker = new google.maps.Marker({
            position: pickupCoords,
            map: map,
            draggable: true,
            label: { text: 'A', color: 'white' },
            icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png',
            title: 'Pickup Location'
        });

        var dropoffMarker = new google.maps.Marker({
            position: dropoffCoords,
            map: map,
            draggable: true,
            label: { text: 'B', color: 'white' },
            icon: 'http://maps.google.com/mapfiles/ms/icons/red-dot.png',
            title: 'Dropoff Location'
        });

        var activeMarker = 'pickup';

        document.getElementById('btn-pickup').addEventListener('click', function () {
            activeMarker = 'pickup';
            this.classList.add('btn-success');
            this.classList.remove('btn-outline-success');
            document.getElementById('btn-dropoff').classList.add('btn-outline-danger');
            document.getElementById('btn-dropoff').classList.remove('btn-danger');
        });

        document.getElementById('btn-dropoff').addEventListener('click', function () {
            activeMarker = 'dropoff';
            this.classList.add('btn-danger');
            this.classList.remove('btn-outline-danger');
            document.getElementById('btn-pickup').classList.add('btn-outline-success');
            document.getElementById('btn-pickup').classList.remove('btn-success');
        });

        map.addListener('click', function (event) {
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();

            if (activeMarker === 'pickup') {
                pickupMarker.setPosition(event.latLng);
                $('#pickup_location').val(lat + ',' + lng);
            } else {
                dropoffMarker.setPosition(event.latLng);
                $('#return_location').val(lat + ',' + lng);
            }
        });

        pickupMarker.addListener('dragend', function (event) {
            $('#pickup_location').val(event.latLng.lat() + ',' + event.latLng.lng());
        });

        dropoffMarker.addListener('dragend', function (event) {
            $('#return_location').val(event.latLng.lat() + ',' + event.latLng.lng());
        });
    }
</script>

<script>
    function calcTotal() {
        const price    = parseFloat($('#input_price').val())    || 0;
        const discount = parseFloat($('#input_discount').val()) || 0;
        const vat      = parseFloat($('#input_vat').val())      || 0;

        const afterDiscount = price - discount;
        const vatAmount     = vat;
        const total         = afterDiscount + vatAmount;

        $('#input_total_price').val(total.toFixed(2));
    }

    $(document).on('input', '#input_price, #input_discount, #input_vat', calcTotal);
</script>