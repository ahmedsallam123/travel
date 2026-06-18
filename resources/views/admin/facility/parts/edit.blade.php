<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image" data-default-file="{{ getFile($obj->image) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('ar') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name[en]" value="{{$obj->getTranslation('name', 'ar')}}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('en') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name[en]" value="{{$obj->getTranslation('name', 'en')}} ">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="country_id" class="form-control-label">{{ trns('facility') }}</label>
                    <select class="form-control" name="type" id="type">
                        <option value="">{{ trns('-- select_facility --') }}</option>
                        <option value="0" {{ $obj->type == 0 ? 'selected' : '' }}>{{ trns('room') }}</option>
                        <option value="1" {{ $obj->type == 1 ? 'selected' : '' }}>{{ trns('lodge') }}</option>
                    </select>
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

    });</script>
