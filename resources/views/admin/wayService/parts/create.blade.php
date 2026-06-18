<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }}
                        {{ trns('arabic') }}</label>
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
                    <label for="name" class="form-control-label">{{ trns('price') }}</label>
                    <input type="number" id="price" min="1" name="price" class="form-control"
                        data-error-message="{{ trns('the price must be larger than 0') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="way" class="form-control-label">{{ trns('organization') }}</label>
                    <select class="form-control" name="organization_id" id="organization_id">
                        <option value="">{{ trns('select') }}</option>
                        @foreach ($organizations as $organization)
                            <option value="{{ $organization->id }}">{{ $organization->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="way" class="form-control-label">{{ trns('way_service_categories') }}</label>
                    <select class="form-control" name="way_service_category_id" id="way_service_category_id">
                        <option value="">{{ trns('select') }}</option>
                        @foreach ($way_services_cats as $obj)
                            <option value="{{ $obj->id }}">{{ $obj->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <input type="hidden" class="form-control" name="module_id" id="module_id" value="4">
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


<script>
    $("document").ready(function() {
        const priceErrorMsg = $("#price").data("error-message");

        $("#price").on("change", function() {
            if ($(this).val() < 0) {
                toastr.error(priceErrorMsg);
            }
        })
    });
</script>
