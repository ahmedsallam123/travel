<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ route('vendor.updateProfile') }}">
        @csrf
        {{-- @method('PUT') --}}
        {{-- <input type="hidden" name="profile" value=1> --}}
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label" name='image'>{{ trns('image') }}</label>
                    <input type="file" class="form-control dropify" name="image" id="image"
                        data-default-file="{{ getFile($vendor->image) }}" data-height="100">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }}</label>
                    <input type="text" class="form-control" name="name" value="{{ $vendor->name }}"
                        id="name">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="email" class="form-control-label">{{ trns('email') }}</label>
                    <input type="text" class="form-control" name="email" value="{{ $vendor->email }}"
                        id="email">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="password" class="form-control-label">{{ trns('password') }}</label>
                    <input type="password" autocomplete="off" class="form-control" name="password" id="password">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="password" class="form-control-label">{{ trns('password_confirmation') }}</label>
                    <input type="password" autocomplete="off" class="form-control" name="password_confirmation"
                        id="password">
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

    });
</script>
{{--
<script>
    $(document).ready(function() {
        $('#fileUpload').fileUpload([
            @foreach ($admin->media as $image)
                {
                    name: "oldImage",
                    size: 0,
                    type: 'old',
                    url: "{{ getFile($image->image) }}",
                },
            @endforeach
        ]);
    });
</script> --}}
