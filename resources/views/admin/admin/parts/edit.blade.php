<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ route('admins.update', $admin->id) }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $admin->id }}" name="id">
        <div class="row">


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
            
            <div class="col-12">
                <div class="form-group">
                    <label for="role_id" class="form-control-label">{{ trns('role') }}</label>
                    <select class="form-control" name="role_id" id="role_id">
                        <option value="">{{ trns('select_role') }}</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @if ($admin->hasRole($role->name)) selected @endif>
                                {{ $role->name }}
                            </option>
                        @endforeach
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

    $('#role_id').select2({
        dropdownParent: $('#editOrCreate .modal-content')

    });
</script>

