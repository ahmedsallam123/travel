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
                    <label for="name_ar" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name_ar"
                           value="{{ $obj->getTranslation('name', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name_en" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name_en"
                           value="{{ $obj->getTranslation('name', 'en') }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="images" class="form-control-label">{{ trns('images') }}</label>
                    <div id="fileUpload"></div>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="location" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="location" readonly
                           value="{{ $obj->location }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                    <input type="text" class="form-control" name="phone" id="phone"
                           value="{{ $obj->phone }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="whatsapp" class="form-control-label">{{ trns('whatsapp') }}</label>
                    <input type="text" class="form-control" name="whatsapp" id="whatsapp"
                           value="{{ $obj->whatsapp }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }}</label>
                    <textarea class="form-control" rows="5" name="about" id="about">{{ $obj->about }}</textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                    <input type="number" name="vat" id="vat" class="form-control"
                           value="{{ $obj->vat }}" />
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="vendor_id" class="form-control-label">{{ trns('vendor') }}</label>
                    <select class="form-control" name="vendor_id" id="vendor_id">
                        <option value="">{{ trns('-- select vendor --') }}</option>
                        @foreach ($vendors as $vendor)
                            <option value="{{ $vendor->id }}"{{ $vendor->id == $obj->vendor_id ? 'selected' : '' }}>
                                {{ $vendor->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="way" class="form-control-label">{{ trns('way') }}</label>
                    <select class="form-control" name="way" id="way">
                        <option value="">{{ trns('-- select way --') }}</option>
                        @foreach ($ways as $way)
                            <option value="{{ $way->id }}" {{ $way->id == $obj->way_id ? 'selected' : '' }}>
                                {{ $way->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input type="file" class="dropify" name="logo" id="logo"
                           data-default-file="{{ getFile($obj->logo) }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="rule" class="form-control-label">{{ trns('rule') }}</label>
                    <textarea class="form-control" rows="5" name="rule" id="rule">{{ $obj->rule }}</textarea>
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


<script>
    $(document).ready(function() {
        $('#fileUpload').fileUpload([
                @foreach ($obj->media as $image)
            {
                name: "oldImage",
                size: 0,
                type: 'old',
                url: "{{ getFile($image->image) }}",
            },
            @endforeach
        ]);
    });
</script>


<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuTilAfnGfkZtIx0T3qf-eOmWZ_N2LpoY&callback=initMap" async defer></script>


<script>
    function initMap() {
        var defaultLocation = {
            lat: 24.7136,
            lng: 46.6753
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
            $('#location').val(lat + ',' + lng);
            $('#map_url').val(lat + ',' + lng);
        });

        map.addListener('click', function(event) {
            marker.setPosition(event.latLng);
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();
            $('#location').val(lat + ',' + lng);
            $('#map_url').val(lat + ',' + lng);
        });
    }
</script>
