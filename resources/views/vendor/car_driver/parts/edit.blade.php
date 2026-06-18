<form id="updateForm" class="editForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
    @csrf
    @method('PUT')
    <div class="row">
        
        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('car') }}</label>
                <select class="form-control" name="car_id">
                    <option value="">-- {{ trns('select') }} --</option>
                    @foreach ($cars as $car)
                        <option value="{{ $car->id }}" {{ $object->car_id == $car->id ? 'selected' : '' }}>
                            {{ $car->code }} - {{ $car->car_model_id }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('driver_name') }}</label>
                <input type="text" class="form-control" name="driver_name" value="{{ $object->driver_name }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('driver_phone') }}</label>
                <input type="text" class="form-control" name="driver_phone" value="{{ $object->driver_phone }}">
            </div>
        </div>

        <div class="col-6">
            <div class="form-group">
                <label class="form-control-label">{{ trns('national_id') }}</label>
                <input type="text" class="form-control" name="national_id" value="{{ $object->national_id }}">
            </div>
        </div>

        <div class="col-12">
            <div class="form-group">
                <label class="form-control-label">{{ trns('status') }}</label>
                <select class="form-control" name="status" id="status-edit">
                    <option value="">{{ trns('select') }}</option>
                    <option value="1" {{ $object->status == 1 ? 'selected' : '' }}>{{ trns('active') }}</option>
                    <option value="0" {{ $object->status == 0 ? 'selected' : '' }}>{{ trns('inactive') }}</option>
                </select>
            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
        <button type="submit" class="btn btn-primary" id="updateButton">{{ trns('save') }}</button>
    </div>

</form>

<script>
    $('.dropify').dropify();
    $('select').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    editScript();    
});</script>