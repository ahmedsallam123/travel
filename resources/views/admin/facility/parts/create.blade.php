<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image" accept="image/*">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name[en]">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name[en]">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="type" class="form-control-label">{{ trns('for') }}</label>
                    <select class="form-control select2"  name="type" id="type">
                        <option value="">{{ trns('select') }}</option>
                        <option value="0">{{ trns('room') }}</option>
                        <option value="1">{{ trns('lodge') }}</option>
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
    $('#type').select2();
</script>
