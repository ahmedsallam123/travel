<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name[ar]" value="{{ $obj->getTranslation('name', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name[en]" value="{{ $obj->getTranslation('name', 'en') }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="chairs" class="form-control-label">{{ trns('chairs') }}</label>
                    <select class="form-control" name="chairs" id="chairs" >
                        <option value=""> - - select - - </option>
                        <option value="4" {{ $obj->chairs == 4 ? 'selected' : '' }}>{{ trns( '4 chairs') }}</option>
                        <option value="14" {{ $obj->chairs == 14 ? 'selected' : '' }}>{{ trns( '14 chairs') }}</option>
                        <option value="20" {{ $obj->chairs == 20 ? 'selected' : '' }}>{{ trns( '20 chairs') }}</option>
                        <option value="30" {{ $obj->chairs == 30 ? 'selected' : '' }}>{{ trns( '30 chairs') }}</option>
                        <option value="40" {{ $obj->chairs == 40 ? 'selected' : '' }}>{{ trns( '40 chairs') }}</option>
                        <option value="50" {{ $obj->chairs == 50 ? 'selected' : '' }}>{{ trns( '50 chairs') }}</option>
                    </select>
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
