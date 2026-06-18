<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-6">
                <div class="form-group">
                    <label for="car_model_id" class="form-control-label">{{ trns('car_model') }}</label>
                    <select class="form-control" name="car_model_id" id="car_model_id">
                        <option value="" selected disabled>{{trns('-- select car model --')}}</option>
                        @foreach ($carModels as $carModel)
                            <option value="{{ $carModel->id }}" {{ $obj->car_model_id == $carModel->id ? 'selected' : '' }}>{{ $carModel->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="company_id" class="form-control-label">{{ trns('company') }}</label>
                    <select class="form-control" name="company_id" id="company_id">
                        <option value="" selected disabled>{{trns('-- select company --')}}</option>
                        @foreach ($companies as $companie)
                            <option value="{{ $companie->id }}" {{ $obj->company_id == $companie->id ? 'selected' : '' }}>{{ $companie->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="code" class="form-control-label">{{ trns('code') }}</label>
                    <input type="text" value="{{ $obj->code }}" class="form-control" name="code" id="code" readonly>
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="plate_number" class="form-control-label">{{ trns('plate_number') }}</label>
                    <input type="text" class="form-control" name="plate_number" id="plate_number" value="{{ $obj->plate_number }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('price_per_day') }}</label>
                    <input type="number" name="price_per_day" class="form-control" value="{{ $obj->price_per_day }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="name" class="form-control-label">{{ trns('price_per_day_foreign') }}</label>
                    <input type="number" name="price_per_day_foreign" class="form-control" value="{{ $obj->price_per_day_foreign }}">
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
