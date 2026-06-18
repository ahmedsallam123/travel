<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


{{--            <div class="col-12">--}}
{{--                <div class="form-group">--}}
{{--                    <label for="image" class="form-control-label">{{ trns('image') }}</label>--}}
{{--                    <input type="file" class="dropify" name="image" id="image">--}}
{{--                </div>--}}
{{--            </div>--}}

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="name" class="form-control-label">{{ trns('name english') }}</label>
                        <input type="text" class="form-control" name="name[en]" id="name">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="name" class="form-control-label">{{ trns('name arabic') }}</label>
                        <input type="text" class="form-control" name="name[ar]" id="name">
                    </div>
                </div>

            </div>






        <div class="mb-3">
            <label for="user_phone" class="form-label">{{trns("User Phone")}}</label>
            <input type="text" class="form-control" id="user_phone" name="user_phone" required>
        </div>

        <div class="mb-3">
            <label for="restaurant_id" class="form-label">{{trns("Restaurant ")}}</label>
            <select class="form-control" name="restaurant_id" id="restaurant_id">
                @foreach($restaurants as $restaurant)
                    <option value="{{$restaurant->id}}">{{$restaurant->name}}</option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label for="client_count" class="form-label">{{trns("Client Count")}}</label>
            <input type="number" class="form-control" id="client_count" name="client_count" required>
        </div>

        <div class="mb-3">
            <label for="date" class="form-label">{{trns("Date")}}</label>
            <input type="date" value="{{\Carbon\Carbon::now()->format('Y-m-d')}}" class="form-control" id="date" name="date" required>
        </div>

        <div class=" row">

            <div class="mb-3 col-6">
                <label for="total_price" class="form-label">{{trns("Total Price")}}</label>
                <input type="number" class="form-control" id="total_price" name="total_price" step="0.01" required>
            </div>

            <div class="mb-3 col-6">
                <label for="total_price_after_vat" class="form-label">{{trns("Total Price After VAT")}}</label>
                <input type="number" class="form-control" id="total_price_after_vat" name="total_price_after_vat" step="0.01" required>
            </div>

        </div>

        <div class="mb-3">
            <label for="discount" class="form-label">{{trns("Discount")}}</label>
            <input type="number" class="form-control" id="discount" name="discount" step="0.01" required>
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
