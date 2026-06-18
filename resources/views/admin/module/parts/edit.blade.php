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
                    <label for="name" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name" value="{{$obj->getTranslation('name', 'ar')}}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name" value="{{$obj->getTranslation('name', 'en')}}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="type" class="form-control-label">{{ trns('type') }}</label>
                    <select class="form-control" name="type" id="type">
                        <option value="0">{{ trns('residence') }}</option>
                        <option value="1">{{ trns('transportation') }}</option>
                        <option value="2">{{ trns('restaurant') }}</option>
                        <option value="3">{{ trns('entertainment') }}</option>
                        <option value="4">{{ trns('car_reservation') }}</option>
                        <option value="5">{{ trns('other') }}</option>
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
    $('.dropify').dropify()
</script>
