<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image"  data-default-file="{{ get_file($obj->image) }}">
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" value="{{ $obj->getTranslation('title' , 'ar') }}" name="title[ar]" id="title">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" value="{{ $obj->getTranslation('title' , 'en') }}" name="title[en]" id="title">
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
