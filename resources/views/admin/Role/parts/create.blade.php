<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('Role') }}</label>
                    <input type="text" class="form-control" name="role" id="role">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="country_id" class="form-control-label">{{ trns('permission') }}</label>
                    <select class="form-control" name="permission_id[]" id="permission_id" multiple>
                        @foreach ($permissions as $permission)
                            <option value="{{ $permission->id }}">{{ trns($permission->name) }}</option>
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

    $('select').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>
