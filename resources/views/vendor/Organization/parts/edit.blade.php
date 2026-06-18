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
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input value="{{$obj->getTranslation("name" , "ar")}}" type="text" class="form-control" name="name[ar]" id="name">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input value="{{$obj->getTranslation("name" , "en")}}" type="text" class="form-control" name="name[en]" id="name">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input data-default-file="{{ get_file($obj->logo) }}" type="file" class="dropify" name="logo" id="logo">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="map_url" class="form-control-label">{{ trns('location') }}</label>
                    <input value="{{$obj->location}}" type="text" class="form-control" name="location" id="map_url" readonly value="{{$obj->location}}">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                    <h5  type="text" class="form-control">{{$obj->vat}}</h5>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                    <input value="{{$obj->phone}}" type="text" class="form-control" name="phone" id="phone">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="whatsapp" class="form-control-label">{{ trns('whatsapp') }}</label>
                    <input value="{{$obj->whatsapp}}" type="text" class="form-control" name="whatsapp" id="whatsapp">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }}</label>
                    <textarea type="text" class="form-control" rows="5" name="about" id="about">{{$obj->about}} </textarea>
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

