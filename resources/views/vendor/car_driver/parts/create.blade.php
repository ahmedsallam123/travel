<form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
    @csrf
    <div class="row">
        
        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('car') }}</label>
                <select class="form-control" name="car_id">
                    <option value="">-- {{ trns('select') }} --</option>
                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}">{{ $car->code }} - {{ $car->car_model_id }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('driver_name') }}</label>
                <input type="text" class="form-control" name="driver_name">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('driver_phone') }}</label>
                <input type="text" class="form-control" name="driver_phone">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('national_id') }}</label>
                <input type="text" class="form-control" name="national_id">
            </div>
        </div>

        <div class="col-12">
            <div class="form-group">
                <label class="form-control-label">{{ trns('status') }}</label>
                <select class="form-control" name="status" id="status">
                    <option value="">{{ trns('select') }}</option>
                    <option value="1">{{ trns('active') }}</option>
                    <option value="0">{{ trns('inactive') }}</option>
                </select>
            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
        <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
    </div>

</form>

<script>
    $('.dropify').dropify();
    $('select#status').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>