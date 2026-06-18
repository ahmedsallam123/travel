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

            <div class="col-12">
                <div class="form-group">
                    <label for="location" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="location" readonly>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                    <input type="number" class="form-control" name="phone" id="phone">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="whatsapp" class="form-control-label">{{ trns('whatsapp') }}</label>
                    <input type="number" class="form-control" name="whatsapp" id="whatsapp">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                    <input type="number" name="vat" id="vat" class="form-control" />
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about" id="about"> </textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input type="file" class="dropify" name="logo" id="logo">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="rule" class="form-control-label">{{ trns('rule') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="rule" id="rule"> </textarea>
{{--                    <div class="col-12">--}}
{{--                        <div class="form-group">--}}
{{--                            <label for="name" class="form-control-label">{{ trns('files') }}</label>--}}
{{--                            <div id="fileUpload"></div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

                    <div class="row mt-2">
                        <div class="col-6">
                            <div class="form-group">
                                <label for="vendor_id" class="form-control-label">{{ trns('vendor') }}</label>
                                <select class="form-control" name="vendor_id" id="vendor_id">
                                    <option value="">{{ trns('-- select vendor --') }}</option>
                                    @foreach ($vendors as $vendor)
                                        <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="form-group">
                                <label for="way" class="form-control-label">{{ trns('way') }}</label>
                                <select class="form-control" name="way_id" id="way_id">
                                    <option value="">{{ trns('-- select way --') }}</option>
                                    @foreach ($ways as $way)
                                        <option value="{{ $way->id }}">{{ $way->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">{{ trns('close') }}</button>
                    <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
                </div>

    </form>
</div>


<script>
    $(document).ready(function() {
        $("#fileUpload").fileUpload();
    });
</script>

<script>
    $('.dropify').dropify();
    $('select').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
    $(document).ready(function() {
        $("#fileUpload").fileUpload();
    });
</script>
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuTilAfnGfkZtIx0T3qf-eOmWZ_N2LpoY&callback=initMap"></script>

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
        });

        map.addListener('click', function(event) {
            marker.setPosition(event.latLng);
            var lat = event.latLng.lat();
            var lng = event.latLng.lng();
            $('#location').val(lat + ',' + lng);
        });
    }
</script>
