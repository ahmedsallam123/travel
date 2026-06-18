<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">

            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('code') }}</label>
                    <input type="text" readonly class="form-control" name="code" id="code" value="{{ $obj->code }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('value') }}</label>
                    <input type="text" class="form-control" name="value" id="value" value="{{ $obj->value }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('from') }}</label>
                    <input type="date" class="form-control" name="from" id="from" value="{{ $obj->from }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('to') }}</label>
                    <input type="date" class="form-control" name="to" id="to" value="{{ $obj->to }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="module_id" class="form-control-label">{{ trns('modules') }}</label>
                    <select class="form-control" name="module_id" id="module_id" >
                        @foreach ($module as $module )
                        <option value="{{ $module->id }}" {{ $obj->module->id == $module->id ? 'selected' : '' }}>{{ $module->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="limit" class="form-control-label">{{ trns('limit') }}</label>
                    <input type="text" class="form-control" name="limit" id="limit" value="{{ $obj->limit }}">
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
