<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">

            <div class="col-12">
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="company_id" class="form-control-label">{{ trns('company') }}</label>
                    <select class="form-control" name="company_id" id="company_id">
                        <option value="">{{ trns('-- select company --') }}</option>
                        @foreach ($companies as $companies)
                            <option value="{{ $companies->id }}" @if ($obj->company_id == $companies->id) selected @endif>{{ $companies->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>



            <div class="col-6">
                <div class="form-group">
                    <label for="city_id" class="form-control-label">{{ trns('city') }}</label>
                    <select class="form-control" name="city_id" id="city_id">
                        <option value="">{{ trns('-- select city --') }}</option>
                        @foreach ($cities as $cities)
                            <option value="{{ $cities->id }}" @if ($obj->city_id == $cities->id) selected @endif>{{ $cities->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('station_name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name"  value="{{ $obj->getTranslation('name', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('station_name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name"  value="{{ $obj->getTranslation('name', 'en') }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="location" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="location" readonly value="{{ $obj->location }}">
                </div>
            </div>
        </div>


        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-success" id="updateButton">{{ trns('update') }}</button>
        </div>
    </form>
</div>


<script>
    $('.dropify').dropify();
    $('select').select2({
        dropdownParent: $('#editOrCreate .modal-content')

    });</script>


<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCfg_eIB8dSjOehFq0O-nMTPQlNL6Lu58g&callback=initMap">
</script>


<script>
    function initMap() {
        var defaultLocation = {lat: 24.7136, lng: 46.6753};
        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 8,
            center: defaultLocation
        });

        var marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true
        });

        google.maps.event.addListener(marker, 'dragend', function (event) {
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();
            $('#location').val(lat + ',' + lng);
        });

        map.addListener('click', function (event) {
            marker.setPosition(event.latLng);
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();
            $('#location').val(lat + ',' + lng);
        });
    }

</script>
