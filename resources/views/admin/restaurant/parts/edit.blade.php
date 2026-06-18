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
                    <label for="name" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name"
                        value="{{$obj->getTranslation('name', 'ar')}} ">
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name"
                        value="{{$obj->getTranslation('name', 'en')}} ">
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="logo" class="form-control-label">{{ trns('logo') }}</label>
                    <input type="file" class="dropify" name="logo" id="logo"
                        data-default-file="{{ asset($obj->logo) }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="media" class="form-control-label">{{ trns('media') }}</label>
                    <input type="file" class="dropify" name="media[]" id="media" multiple
                        data-default-file="{{ $obj->media->first() ? asset($obj->media->first()->image) : '' }}">
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="location" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" value="{{$obj->location}}" name="location" id="location"
                        readonly>
                </div>
            </div>

            <div class="row">
                <!-- VAT Input -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                        <input value="{{$obj->vat}}" type="number" class="form-control" name="vat" id="vat">
                    </div>
                </div>

                <!-- Menu Status Dropdown -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="has_menu" class="form-control-label">{{ trns("choose menu status") }}</label>
                        <select name="has_menu" id="has_menu" class="form-control">
                            <option value="0" {{$obj->has_menu == 0 ? "selected" : ""}}> {{ trns('no') }}</option>
                            <option value="1" {{$obj->has_menu == 1 ? "selected" : ""}}> {{ trns('yes') }}</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }}</label>
                    <textarea type="text" class="form-control" name="about" id="about">
                        {{$obj->about}}
                    </textarea>
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="rule" class="form-control-label">{{ trns('rules') }}</label>
                    <textarea class="form-control" name="rule" id="rule">{{  $obj->rule}}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="restaurant_category_id" class="form-control-label">{{ trns(' category') }}</label>
                    <select class="form-control" name="restaurant_category_id" id="restaurant_category_id">
                        @foreach ($restaurantCategories as $restaurantCategory)
                            <option value="{{ $restaurantCategory->id }}"
                                {{ $restaurantCategory->id == $obj->restaurant_category_id ? 'selected' : '' }}>
                                {{ $restaurantCategory->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <label for="vendors" class="form-control-label">{{ trns(' vendors') }}</label>
                @if($vendors)
                    <div class="col-6">
                        <div class="form-group">
                            <select class="form-control" name="vendor_id" id="vendor_id">
                                @foreach ($vendors as $vendor)
                                    <option value="{{ $vendor->id }}"
                                        {{ $vendor->id == $obj->vendor_id ? 'selected' : '' }}>
                                        {{ $vendor->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                @else
                    <p class="form-control bg-danger">no vendors in restaurant modules</p>
                @endif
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

<script>
    tinymce.init({
        selector: '#rule',
        menubar: false,
        plugins: 'code',
        toolbar: 'undo redo | bold italic | code',
    });
</script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>