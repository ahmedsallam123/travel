<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">

            <div id="map" style="height: 400px; width: 100%;"></div>

            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input type="file" class="dropify" name="logo" id="logo">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('images') }}</label>
                    <div id="fileUpload"></div>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title_in_arabic') }}</label>
                    <input type="text" class="form-control" name="title[ar]" id="title[ar]">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title_in_english') }}</label>
                    <input type="text" class="form-control" name="title[en]" id="title[en]">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="map_url" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="map_url" readonly>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="service" class="form-control-label">{{ trns('service') }}</label>
                    <select name="service_id" class="form-control">
                        @foreach($services as $service)
                            <option value="{{$service->id}}">{{$service->title}}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                    <input type="number" class="form-control" name="phone" id="phone" >
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="whatsapp" class="form-control-label">{{ trns('whatsapp') }}</label>
                    <input type="number" class="form-control" name="whatsapp" id="whatsapp" >
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('description_in_arabic') }}</label>
                    <textarea class="form-control" name="about[ar]" id="about[ar]" rows="3"></textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('description_in_english') }}</label>
                    <textarea class="form-control" name="about[en]" id="about[en]" rows="3"></textarea>
                </div>
            </div>


        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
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
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCfg_eIB8dSjOehFq0O-nMTPQlNL6Lu58g&callback=initMap">
</script>


<script>
    $(document).ready(function () {
        $("#fileUpload").fileUpload();
    });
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


