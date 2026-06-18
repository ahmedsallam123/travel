<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="title" class="form-control-label">{{ trns('name_arabic') }}</label>
                        <input type="text" class="form-control"
                            name="name[ar]"value="{{ $obj->getTranslation('name', 'ar') }}">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="title" class="form-control-label">{{ trns('name_english') }}</label>
                        <input type="text" class="form-control" name="name[en]"
                            value="{{ $obj->getTranslation('name', 'en') }}">
                    </div>
                </div>
            </div>


            <div class="col-12 m-3">
                <label for="restaurant_id">{{ trns('restaurant_id') }}</label>
                <select class="form-control" name="restaurant_id" id="restaurant_id">
                    <option value="" selected disabled>{{ trns('select') }}</option>
                    @foreach ($restaurants as $restaurant)
                        <option class="form-control" value="{{ $restaurant->id }}"
                            @if ($restaurant->id == $obj->restaurant_id) selected @endif>{{ $restaurant->name }}</option>
                    @endforeach
                </select>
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
