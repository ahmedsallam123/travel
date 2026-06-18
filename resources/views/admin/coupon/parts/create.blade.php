<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('code') }}</label>
                    <input type="text" readonly class="form-control" name="code" id="code"
                           value="{{ $code }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('value') }}</label>
                    <input type="number" class="form-control" name="value" id="value">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="from" class="form-control-label">{{ trns('from') }}</label>
                    <input type="date" class="form-control" name="from" id="from" value="{{ date('Y-m-d') }}"
                           min="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('to') }}</label>
                    <input type="date" class="form-control" name="to" id="to" value="{{ date('Y-m-d') }}"
                           min="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="module_id" class="form-control-label">{{ trns('modules') }}</label>
                    <select class="form-control" name="module_id" id="module_id">
                        <option value="">{{ trns('select') }}</option>
                        @foreach ($module as $module)
                            <option value="{{ $module->id }}">{{ $module->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="limit" class="form-control-label">{{ trns('limit') }}</label>
                    <input type="number" class="form-control" name="limit" id="limit">
                </div>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
        </div>

    </form>
</div>



@section('js')
    <script>
        $('.dropify').dropify();

        $('select').select2({
            dropdownParent: $('#editOrCreate .modal-content')
        });
    </script>
@endsection
