<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">



            <div class="col-9">
                <div class="form-group">
                    <label for="subject" class="form-control-label">{{ trns('subject') }}</label>
                    <input type="text" class="form-control" name="subject" id="subject">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="module_id" class="form-control-label">{{ trns('modules') }}</label>
                    <select class="form-control" name="module_id" id="module_id">
                        @foreach ($module as $module )
                        <option value="{{ $module->id}}">{{ $module->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-9">
                <div class="form-group">
                    <label for="message" class="form-control-label">{{ trns('message') }}</label>
                    <input type="text" class="form-control" name="message" id="message">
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

    });</script>
