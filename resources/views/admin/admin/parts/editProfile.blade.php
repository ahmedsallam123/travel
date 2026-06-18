<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ route('admins.update', $admin->id) }}">
        @csrf
        @method('PUT')
        <input type="hidden" name="profile" value=1>
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="name" class="form-control-label" name='image'>{{ trns('image') }}</label>
                    <input type="file" class="form-control dropify" name="image" id="image"
                        data-default-file="{{ getFile($admin->image) }}" data-height="100">
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('name') }}</label>
                    <input type="text" class="form-control" name="name" value="{{ $admin->name }}"
                        id="name">
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="email" class="form-control-label">{{ trns('email') }}</label>
                    <input type="text" class="form-control" name="email" value="{{ $admin->email }}"
                        id="email">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="password" class="form-control-label">{{ trns('password') }}</label>
                    <input type="password" autocomplete="new-password" class="form-control" name="password"
                        id="password">
                </div>
            </div>
            
            <div class="col-6">
                <div class="form-group">
                    <label for="password" class="form-control-label">{{ trns('password_confirmation') }}</label>
                    <input type="password" autocomplete="new-password" class="form-control" name="password_confirmation"
                        id="password">
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label for="code" class="form-control-label">{{ trns('code') }}</label>
                    <span class="form-control text-center">{{ $admin->code }}</span>
                    <input hidden type="hidden" class="form-control" name="code" value="{{ $admin->code }}"
                        id="code">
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
