<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


            <div class="col-12">
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('images') }}</label>
                    <div id="fileUpload"></div>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }} {{ trns('arabic') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about[ar]" id="about"></textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }} {{ trns('english') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about[en]" id="about"></textarea>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="stars" class="form-control-label">{{ trns('stars') }}</label>

                    <select class="form-control" name="stars" id="stars">
                        <option value="" selected disabled>{{trns('select')}}</option>
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">
                                {{ str_repeat('★', $i) }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="place_id" class="form-control-label">{{ trns('place') }}</label>
                    <select class="form-control" name="place_id" id="place_id">
                        <option value="" selected disabled>{{trns('select')}}</option>

                        @foreach ($places as $place)
                            <option value="{{ $place->id }}">{{ $place->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="city_id" class="form-control-label">{{ trns('city') }}</label>
                    <select class="form-control" name="city_id" id="city_id">
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}">{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="vendor_id" class="form-control-label">{{ trns('vendor') }}</label>
                    <select class="form-control" name="vendor_id" id="vendor_id">
                        <option value="" selected disabled>{{trns('select')}}</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}">{{ $vendor->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="facility_ids" class="form-control-label">{{ trns('facilities') }}</label>
                    <select class="form-control" name="facility_ids[]" id="facility_ids" multiple>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}">{{ $facility->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="vat" class="form-control-label">{{ trns('vat') }} ( %)</label>
                    <input type="number" class="form-control" name="vat" id="vat" step="0.01" >
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="map_url" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="map_url" readonly>
                </div>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
        </div>

    </form>
</div>



<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCfg_eIB8dSjOehFq0O-nMTPQlNL6Lu58g&callback=initMap">
</script>


<script>
    $(document).ready(function () {
        $("#fileUpload").fileUpload();
    });
</script>


<script>
    $('.dropify').dropify();

    $('#facility_ids,#vendor_id,#place_id,#city_id,#stars').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>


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
            $('#map_url').val(lat + ',' + lng);
        });

        map.addListener('click', function (event) {
            marker.setPosition(event.latLng);
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();
            $('#map_url').val(lat + ',' + lng);
        });
    }

</script>
