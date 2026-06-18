<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name_in_arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name[ar]">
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
                    <label for="chairs" class="form-control-label">{{ trns('chairs') }}</label>
                    <select class="form-control" name="chairs" id="chairs">
                        <option value=""> {{trns('select')}} </option>
                        <option value="4">{{ trns( '4 chairs') }}</option>
                        <option value="14">{{ trns( '14 chairs') }}</option>
                        <option value="20">{{ trns( '20 chairs') }}</option>
                        <option value="30">{{ trns( '30 chairs') }}</option>
                        <option value="40">{{ trns( '40 chairs') }}</option>
                        <option value="50">{{ trns( '50 chairs') }}</option>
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
    $('select#chairs').select2({
        dropdownParent: $('#editOrCreate .modal-content')

    });</script>
