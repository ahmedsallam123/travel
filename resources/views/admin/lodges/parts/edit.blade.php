<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-12">
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label" name='logo'>{{ trns('logo') }}</label>
                    <div id="fileUpload"></div>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name"
                        value="{{ $obj->getTranslation('name', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name"
                        value="{{ $obj->getTranslation('name', 'en') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }} {{ trns('arabic') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about[ar]" id="about">{{ $obj->getTranslation('about', 'ar') }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }} {{ trns('english') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about[en]" id="about">{{ $obj->getTranslation('about', 'en') }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="stars" class="form-control-label">{{ trns('stars') }}</label>

                    <select class="form-control" name="stars" id="stars">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}" {{ $obj->stars == $i ? 'selected' : '' }}>
                                {{ str_repeat('★', $i) }}
                            </option>
                        @endfor

                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="place_id" class="form-control-label">{{ trns('places') }}</label>
                    <select class="form-control" name="place_id" id="place_id">
                        @foreach ($places as $place)
                            <option value="{{ $place->id }}" {{ $place->id == $obj->place_id ? 'selected' : '' }}>
                                {{ $place->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="city_id" class="form-control-label">{{ trns('cities') }}</label>
                    <select class="form-control" name="city_id" id="city_id">
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" {{ $city->id == $obj->city_id ? 'selected' : '' }}>
                                {{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="vendor_id" class="form-control-label">{{ trns('vendors') }}</label>
                    <select class="form-control" name="vendor_id" id="vendor_id">
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}"
                                {{ $vendor->id == $obj->vendor_id ? 'selected' : '' }}>{{ $vendor->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="facility_ids" class="form-control-label">{{ trns('facilities') }}</label>
                    <select class="form-control" name="facility_ids[]" id="facility_ids" multiple>
                        @foreach ($facilities->get() as $facility)
                            <option value="{{ $facility->id }}" @if (in_array($facility->id, $modelFacilities)) selected @endif>
                                {{ $facility->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                    <input type="number" class="form-control" name="vat" id="vat" step="0.01"
                        value="{{ $obj->vat }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="map_url" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="map_url" readonly
                        value="{{ $obj->location }} ">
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

    });
</script>

<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuTilAfnGfkZtIx0T3qf-eOmWZ_N2LpoY&callback=initMap"></script>

<script>
    $(document).ready(function() {
        $('#fileUpload').fileUpload([
            @foreach ($obj->media as $image)
                {
                    name: "{{ trnsNumber($loop->index + 1, 'image') }}",
                    size: "{{ getFileSize($image->image) }}",
                    type: 'old',
                    url: "{{ getFile($image->image) }}",
                },
            @endforeach
        ]);
    });
</script>


<script>
    function initMap() {
        var defaultLocation = {
            lat: {{ $obj->location ? explode(',', $obj->location)[0] : 24.7136 }},
            lng: {{ $obj->location ? explode(',', $obj->location)[1] : 46.6753 }}
        };

    var map = new google.maps.Map(document.getElementById('map'), {
        zoom: 8,
        center: defaultLocation
    });

    var marker = new google.maps.Marker({
        position: defaultLocation,
        map: map,
        draggable: true
    });

    google.maps.event.addListener(marker, 'dragend', function(event) {
        var lat = event.latLng.lat();
        var lng = event.latLng.lng();
        $('#map_url').val(lat + ',' + lng);
    });

    map.addListener('click', function(event) {
        marker.setPosition(event.latLng);
        var lat = event.latLng.lat();
        var lng = event.latLng.lng();
        $('#map_url').val(lat + ',' + lng);
    });
    }
</script>
