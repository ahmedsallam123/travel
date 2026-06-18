<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">
                        {{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name"
                        value="{{ $obj->getTranslation('name', 'ar') }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">
                        {{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name"
                        value="{{ $obj->getTranslation('name', 'en') }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('offer_count') }}</label>
                    <input type="number" class="form-control" name="offer_count" id="offer_count"
                        value="{{ $obj->offer_count }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('price') }}</label>
                    <input type="number" class="form-control" name="price" id="price"
                        value="{{ $obj->price }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('discount') }}</label>
                    <input type="number" class="form-control" name="discount" id="discount"
                        value="{{ $obj->discount }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('period') }}</label>
                    <input type="number" class="form-control" name="period" id="period"
                        value="{{ $obj->period }}">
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
