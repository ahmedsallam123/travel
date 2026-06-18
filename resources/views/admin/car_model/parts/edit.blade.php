
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $object->id }}" name="id">
        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name[ar]" value="{{ $object->getTranslation('name', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name[en]" value="{{ $object->getTranslation('name', 'en') }}">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="chairs" class="form-control-label">{{ trns('chairs') }}</label>
                    <select class="form-control" name="chairs" id="chairs" >
                        <option value=""> - - select - - </option>
                        <option value="4" {{ $object->chairs == 4 ? 'selected' : '' }}>{{ trns( '4 chairs') }}</option>
                        <option value="7" {{ $object->chairs == 7 ? 'selected' : '' }}>{{ trns( '7 chairs') }}</option>
                        <option value="14" {{ $object->chairs == 14 ? 'selected' : '' }}>{{ trns( '14 chairs') }}</option>
                        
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
