<div class="modal-body">
    <form id="addForm" class="addForm" method="POST" enctype="multipart/form-data" action="{{ $storeRoute }}">
        @csrf
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image">
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="name" class="form-control-label">{{ trns('title_arabic') }}</label>
                        <input type="text" class="form-control" name="title[ar]">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="title" class="form-control-label">{{ trns('title_english') }}</label>
                        <input type="text" class="form-control" name="title[en]">
                    </div>
                </div>
            </div>

            @if ($restaurants)
                <div class="col-12 m-3">
                    <label for="restaurant_id">{{ trns('restaurants') }}</label>
                    <select class="form-control" name="restaurant_id" id="restaurant_id">
                        <option value="" selected disabled>{{ trns('select') }}</option>
                        @foreach ($restaurants as $restaurant)
                            <option class="form-control" value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if ($restaurantMenuCategory)
                <div class="col-12 m-3">
                    <label for="restaurant_id">{{ trns('restaurant_menu_category') }}</label>
                    <select class="form-control" name="restaurant_menu_category_id" id="restaurant_id">
                        <option value="" selected disabled>{{ trns('select') }}</option>
                        @foreach ($restaurantMenuCategory as $restaurantMenu)
                            <option class="form-control" value="{{ $restaurantMenu->id }}">{{ $restaurantMenu->name }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('description') }}</label>
                    <input type="text" class="form-control" name="description">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('price') }}</label>
                    <input type="number" class="form-control" name="price">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('discount') }}</label>
                    <input type="number" class="form-control" name="discount">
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
