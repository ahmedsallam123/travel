<form id="addForm" class="addForm" method="POST" action="{{ $storeRoute }}">
    @csrf

    <div class="row">
            
        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('user') }}</label>
                <select name="user_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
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
                        <option value="{{ $driver->id }}">{{ $driver->driver_name }}</option>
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
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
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
                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('pickup_date') }}</label>
                <input type="date" name="pickup_date" class="form-control">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('return_date') }}</label>
                <input type="date" name="return_date" class="form-control">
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
                <input type="text" class="form-control" name="pickup_location" id="pickup_location" readonly>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('return_location') }}</label>
                <input type="text" class="form-control" name="return_location" id="return_location" readonly>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('passengers_count') }}</label>
                <input type="number" name="passengers_count" class="form-control">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('car') }}</label>
                <select name="car_id" id="car_id" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}">{{ $car->code }}</option>
                    @endforeach
                </select>
            </div>
        </div>



        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('person_type') }}</label>
                <select name="person_type" id="person_type" class="form-control select2">
                    <option value="">{{ trns('select') }}</option>
                    <option value="egyptian">{{ trns('egyptian') }}</option>
                    <option value="foreign">{{ trns('foreign') }}</option>
                </select>
            </div>
        </div>

        
        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('price_day') }}</label>
                <input type="number" name="price_per_day" id="price_per_day" 
                    class="form-control" readonly>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('days_count') }}</label>
                <input type="number" name="days_count" id="days_count" class="form-control">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('discount') }}</label>
                <input type="number" step="0.01" name="discount" id="input_discount" class="form-control">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('vat') }}</label>
                <input type="number" step="0.01" name="vat" id="input_vat" class="form-control"
                    value="{{ old('vat', $reservation->car->company->vat ?? '') }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('total_price') }}</label>
                <input type="number" step="0.01" name="total_price" id="input_total_price" class="form-control">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label>{{ trns('status') }}</label>
                <select name="status" class="form-control select2">
                    <option value="0">Pending</option>
                    <option value="1">Confirmed</option>
                    <option value="2">Completed</option>
                    <option value="3">Cancelled</option>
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

    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 10,
        center: defaultLocation
    });

  
    var pickupMarker = new google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true,
        label: { text: 'A', color: 'white' },
        icon: 'http://maps.google.com/mapfiles/ms/icons/green-dot.png',
        title: 'Pickup Location'
    });

    
    var dropoffMarker = new google.maps.Marker({
        position: defaultLocation,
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
$(document).ready(function () {

    const pricesRoute = "{{ route('cars.prices', ':id') }}";

    function calcTotal() {

        const pricePerDay = parseFloat($('#price_per_day').val()) || 0;
        const days        = parseFloat($('#days_count').val()) || 0;
        const discount    = parseFloat($('#input_discount').val()) || 0;
        const vat         = parseFloat($('#input_vat').val()) || 0;

        const subtotal = pricePerDay * days;
        const total = (subtotal - discount) + vat;

        $('#input_total_price').val(total.toFixed(2));
    }

    function fetchPrice() {

        const carId = $('#car_id').val();
        const personType = $('#person_type').val();

        if (!carId || !personType) {
            $('#price_per_day').val('');
            calcTotal();
            return;
        }

        const url = pricesRoute.replace(':id', carId);

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {

                let price = 0;

                if (personType === 'egyptian') {
                    price = data.price_per_day;
                } else {
                    price = data.price_per_day_foreign;
                }

                $('#price_per_day').val(price);

                calcTotal();
            }
        });
    }

    $('#car_id, #person_type').on('change', fetchPrice);

    $(document).on(
        'input',
        '#price_per_day, #days_count, #input_discount, #input_vat',
        calcTotal
    );

});
</script>
