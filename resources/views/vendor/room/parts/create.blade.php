<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('arabic') }}</label>
                    <input type="text" class="form-control" name="name[ar]" id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }} {{ trns('english') }}</label>
                    <input type="text" class="form-control" name="name[en]" id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="type"  class="form-control-label">{{ trns('type') }}</label>
                    <select class="form-control"  name="type" id="type">
                        <option value="" selected disabled>{{ trns('select') }}</option>
                        <option value="0">{{ trns('single') }}</option>
                        <option value="1">{{ trns('doublesss') }}</option>
                        <option value="2">{{ trns('triple') }}</option>
                    </select>
                </div>
            </div>



            <div class="col-6">
                <div class="form-group">
                    <label for="beds" class="form-control-label">{{ trns('capacity') }}</label>
                    <input type="number" readonly class="form-control" name="beds" id="beds">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="lodge_id" class="form-control-label">{{ trns('lodge') }}</label>
                    <select class="form-control" disabled name="lodge_id" id="lodge_id">
                        <option value="" selected disabled>{{ trns('select') }}</option>
                        @foreach ($lodges as $lodge)
                            <option value="{{ $lodge->id }}">{{ $lodge->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="facility_ids" class="form-control-label">{{ trns('facilities') }}</label>
                    <select class="form-control" name="facility_ids[]" id="facility_ids" multiple>
                        @foreach ($facilities as $facility)
                            <option value="{{ $facility->id }}">{{ $facility->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('price') }}</label>
                    <input type="text" class="form-control" name="price" id="price">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="recommend_id" class="form-control-label">{{ trns('recommend room') }}</label>
                    <select class="form-control" name="recommend_id" id="recommend_id">
                        <option value="">{{ trns('no_rooms_found') }}</option>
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

    // for recommend room

    $('select[name="lodge_id"]').on('change', function() {
        var lodge_id = $(this).val();
        var type = $('select[name="type"]').val();
        $.ajax({
            url: "{{ route('room.recommend') }}",
            type: 'GET',
            data: {
                lodge_id: lodge_id,
                type: type
            },
            success: function(data) {

                var recommend = $('select[name="recommend_id"]');
                recommend.empty();
                if (data.length == 0) {

                    recommend.append('<option value="">{{ trns('no_rooms_found') }}</option>');
                    return;
                }

                recommend.append('<option value="">{{ trns('select room') }}</option>');
                $.each(data, function(key, value) {
                    recommend.append('<option value="' + key + '">' + value + '</option>');
                });
            }
        });
    });
    //##___________________________##

    // for capacity

    $('#type').on('change', function() {
            var type = $(this).val();


        if (type == '') {
            $('input[name="beds"]').val('');
        } else if (type == 0) {
            $('input[name="beds"]').val(1);
        } else if (type == 1) {
            $('input[name="beds"]').val(2);
        } else if (type == 2) {
            $('input[name="beds"]').val(3);
        }
    });

    $('select[name="type"]').on('change', function() {

        var type = $(this).val();



        var logeselect = $('select[name="lodge_id"]');
        logeselect.prop('disabled', type === '');
        logeselect.val('');
        logeselect.trigger('change');

        $('select[name="recommend_id"]').empty();
        if (type === '') {
            $('select[name="recommend_id"]').append('<option value="">{{ trns("select_room") }}</option>');
        }
    });





    //##___________________________##

    // $('select[name="lodge_id"]').trigger('change');
</script>
