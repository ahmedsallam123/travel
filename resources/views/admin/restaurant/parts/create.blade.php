<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">

            <div class="col-12">
                <div id="map" style="height: 400px; width: 100%;"></div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name">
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
                    <label for="media" class="form-control-label">{{ trns('media') }}</label>
                    <input type="file" class="dropify" name="media[]" id="media" multiple>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="location" class="form-control-label">{{ trns('location') }}</label>
                    <input type="text" class="form-control" name="location" id="location" readonly>
                </div>
            </div>
            <div class="row">
                <!-- VAT Input -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="vat" class="form-control-label">{{ trns('vat') }}</label>
                        <input type="number" class="form-control" min="0" name="vat" id="vat">
                    </div>

                </div>

                <!-- Menu Status Dropdown -->
                <div class="col-6">
                    <div class="form-group">
                        <label for="has_menu" class="form-control-label">{{ trns("choose_menu_status") }}</label>
                        <select name="has_menu" id="has_menu" class="form-control">
                            <option value="0">{{ trns('no') }}</option>
                            <option value="1">{{ trns('yes') }}</option>
                        </select>
                    </div>
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="about" class="form-control-label">{{ trns('about') }}</label>
                    <textarea type="text" class="form-control" name="about" id="about" ></textarea>
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="rule" class="form-control-label">{{ trns('rules') }}</label>
                    <textarea type="text" class="form-control" name="rule"  ></textarea>
                </div>
            </div>



            <div class="col-6">
                <label for="restaurant_category_id" class="form-control-label">{{ trns('category') }}</label>


                        <div class="form-group">
                            <select class="form-control" name="restaurant_category_id" id="restaurant_category_id">
                                <option value="" selected disabled>{{ trns('select') }}</option>

                            @foreach ($restaurantCategories as $restaurantCategory)
                                    <option value="{{ $restaurantCategory->id }}">{{ $restaurantCategory->name }}</option>
                            @endforeach

                            </select>
                        </div>

            </div>

            <div class="col-6">
                <label for="vendors" class="form-control-label">{{ trns('vendor') }}</label>
                    <div class="form-group">
                        <select class="form-control" name="vendor_id" id="vendor_id">
                            <option value="" selected disabled>{{ trns('select') }}</option>
                            @foreach ($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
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
    $('#restaurant_category_id, #vendor_id, #has_menu').select2({
        dropdownParent: $('#editOrCreate .modal-content')

    });
</script>


<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCuTilAfnGfkZtIx0T3qf-eOmWZ_N2LpoY&callback=initMap">
</script>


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

<script>
    tinymce.init({
        selector: '#rule',
        menubar: false,
        plugins: 'code',
        toolbar: 'undo redo | bold italic | code',
    });
</script>
<script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
