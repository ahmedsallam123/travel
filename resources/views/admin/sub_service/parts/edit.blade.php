<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div id="map" style="height: 400px; width: 100%;"></div>

            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input type="file" class="dropify" name="logo" id="logo"  data-default-file="{{ get_file($obj->logo) }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label" name='images'>{{ trns('images') }}</label>
                    <div id="fileUpload"></div>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title_in_arabic') }}</label>
                    <input type="text" class="form-control" value="{{$obj->getTranslation("title" , "ar")}}" name="title[ar]" id="title[ar]">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title_in_english') }}</label>
                    <input type="text" class="form-control" value="{{$obj->getTranslation("title" , "en")}}" name="title[en]" id="title[en]">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="map_url" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" value="{{$obj->location}}" id="map_url" readonly>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="service" class="form-control-label">{{ trns('service') }}</label>
                    <select name="service_id" class="form-control">
                        <option value="{{$obj->service->id}}">{{$obj->service->title}}</option>
                        @foreach($services as $service)
                            <option value="{{$service->id}}">{{$service->title}}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="phone" class="form-control-label">{{ trns('phone') }}</label>
                    <input type="number" class="form-control" value="{{$obj->phone}}" name="phone" id="phone" >
                </div>
            </div>
            
            <div class="col-6">
                <div class="form-group">
                    <label for="whatsapp" class="form-control-label">{{ trns('whatsapp') }}</label>
                    <input type="number" class="form-control" value="{{$obj->whatsapp}}" name="whatsapp" id="whatsapp" >
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('description_in_arabic') }}</label>
                    <textarea class="form-control" name="about[ar]" id="about[ar]" rows="3">{{$obj->getTranslation("about" , "ar")}}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('description_in_english') }}</label>
                    <textarea class="form-control" name="about[en]" id="about[en]" rows="3">{{$obj->getTranslation("about" , "en")}}</textarea>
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
                    name: "{{ trnsNumber($loop->index + 1, 'image') }}",
                    size: "{{ getFileSize($image->image) }}",
                    type: 'old',
                    url: "{{ getFile($image->image) }}",
                },
            @endforeach
        ]);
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
