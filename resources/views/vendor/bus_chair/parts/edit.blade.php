<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">

        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="bus_id" class="form-control-label">{{ trns('Bus') }}</label>
                    <select class="form-control" name="bus_id" id="bus_id">
                        <option value="" selected >{{trns('-- select bus --')}}</option>
                        @foreach ($buses as $bus)
                            <option value="{{ $bus->id }}" {{ $obj->bus_id == $bus->id ? 'selected' : '' }}> {{ $bus->busModel->name}} ( {{ $bus->code}} ) </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('chair number') }}</label>
                    <input type="number" class="form-control" name="number" id="number" value="{{ $obj->number }}">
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
