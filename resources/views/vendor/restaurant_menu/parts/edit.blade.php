<div class="modal-body">
    <form id="editForm" class="editForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image"
                        data-default-file="{{ getFile($obj->image )}}">
                </div>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="form-group">
                        <label for="title_ar" class="form-control-label">{{ trns('title_arabic') }}</label>
                        <input type="text" class="form-control" name="title[ar]" 
                               value="{{ $obj->getTranslation('title','ar') }}">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label for="title_en" class="form-control-label">{{ trns('title_english') }}</label>
                        <input type="text" class="form-control" name="title[en]" 
                               value="{{ $obj->getTranslation('title','en') }}">
                    </div>
                </div>
            </div>

            @if ($restaurants)
                <div class="col-12 m-3">
                    <label for="restaurant_id">{{ trns('restaurants') }}</label>
                    <select class="form-control" name="restaurant_id" id="restaurant_id">
                        <option value="" disabled>{{ trns('select') }}</option>
                        @foreach ($restaurants as $restaurant)
                            <option class="form-control" value="{{ $restaurant->id }}" 
                                {{ $obj->restaurant_id == $restaurant->id ? 'selected' : '' }}>
                                {{ $restaurant->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            @if ($restaurantMenuCategory)
                <div class="col-12 m-3">
                    <label for="restaurant_menu_category_id">{{ trns('restaurantMenuCategory') }}</label>
                    <select class="form-control" name="restaurant_menu_category_id" id="restaurant_menu_category_id">
                        <option value="" disabled>{{ trns('select') }}</option>
                        @foreach ($restaurantMenuCategory as $restaurantMenu)
                            <option class="form-control" value="{{ $restaurantMenu->id }}"
                                {{ $obj->restaurant_menu_category_id == $restaurantMenu->id ? 'selected' : '' }}>
                                {{ $restaurantMenu->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-6">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }}</label>
                    <input type="text" class="form-control" name="description" value="{{ $obj->description }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('price') }}</label>
                    <input type="number" class="form-control" name="price" value="{{ $obj->price }}">
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label for="discount" class="form-control-label">{{ trns('discount') }}</label>
                    <input type="number" class="form-control" name="discount" value="{{ $obj->discount }}">
                </div>
            </div>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary" id="editButton">{{ trns('update') }}</button>
        </div>
    </form>
</div>



<script>
    $('.dropify').dropify();
</script>
