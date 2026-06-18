<div class="modal-body">
    <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
        @csrf
        @method('PUT')
        <input type="hidden" value="{{ $obj->id }}" name="id">
        <div class="row">


            <div class="col-12">
                <div class="form-group">
                    <label for="image" class="form-control-label">{{ trns('image') }}</label>
                    <input type="file" class="dropify" name="image" id="image"
                        data-default-file="{{ getFile($obj->image) }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title') }} {{ trns('ar') }}</label>
                    <input type="text" class="form-control" name="title[ar]" id="title"
                        value="{{ $obj->getTranslation('title', 'ar') }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title') }} {{ trns('en') }}</label>
                    <input type="text" class="form-control" name="title[en]" id="title"
                        value="{{ $obj->getTranslation('title', 'en') }} ">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }}
                        {{ trns('ar') }}</label>
                    <textarea rows="4" type="text" class="form-control" name="description[ar]" id="description">{{ $obj->getTranslation('description', 'en') }}</textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }}
                        {{ trns('en') }}</label>
                    <textarea rows="4" type="text" class="form-control" name="description[en]" id="description"> {{ $obj->getTranslation('description', 'en') }}</textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="from" class="form-control-label">{{ trns('from') }}</label>
                    <input type="date" min="0" class="form-control" name="from" id="from"
                        value="{{ $obj->from }}">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="to" class="form-control-label">{{ trns('to') }}</label>
                    <input type="date" class="form-control" name="to"  id="to"
                        value="{{ $obj->to }}">
                </div>
            </div>


            <div class="col-12">
                <div class="form-group">
                    <label for="discount" class="form-control-label">{{ trns('discount') }}</label>
                    <input type="number" class="form-control" name="discount" id="discount"
                        value="{{ $obj->discount }}">
                </div>
            </div>


            <div class="col-6">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('module') }}</label>
                    <select class="form-control select2" name="module_id" id="module_id">
                        <option value="" selected>{{ trns('select') }}</option>
                        @foreach ($modules as $vendorModule)
                            <option value="{{ $vendorModule->module->id }}"
                                {{ $vendorModule->module->id == $obj->module_id ? 'selected' : '' }}>
                                {{ $vendorModule->module->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-6" id="dynamic_category_container" style="display: none;">
                <div class="form-group">
                    <label for="model_id" class="form-control-label">{{ trns('category') }}</label>
                    <select id="model_id" class="form-control select2" name="model_id">
                        <input type="hidden" id="model_type" name="model_type" value="category">
                        <option value="">{{ trns('select') }}</option>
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
    $('#module_id, #model_id').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>

@if ($obj)
    <script>
        let savedModelTypeFull = "{{ str_replace('\\', '\\\\', $obj->model_type) }}"; // App\Models\Lodge
        let savedModelTypeBase = "{{ class_basename($obj->model_type) }}";            // Lodge
        let savedModelId       = "{{ $obj->model_id }}";
    </script>
@endif

<script>
    $(document).ready(function () {

        function loadCategories(moduleId) {
            if (moduleId) {
                $.ajax({
                    url: '{{ route("getCategoryModule") }}',
                    type: 'GET',
                    data: { module_id: moduleId },
                    success: function (response) {
                        let data = response.data;

                        $('#dynamic_category_container').show();

                        let $container = $('#dynamic_category_container');
                        $container.empty();

                        let label = `<label for="model_id" class="form-control-label">${data.input_label}</label>`;
                        let select = `
                            <input type="hidden" id="model_type" name="model_type" value="${data.model_type}">
                            <select name="model_id" id="model_id" class="form-control select2">
                                <option value="">{{ trns('select') }}</option>
                                ${data.items.map(item => {
                                    let name = item.name?.ar || item.name || 'No name';
                                    let selected = '';

                                    // مقارنة بالاسم الكامل أو المختصر
                                    if ((savedModelTypeFull === data.model_type || savedModelTypeBase === data.model_type)
                                        && savedModelId == item.id.toString()) {
                                        selected = 'selected';
                                    }

                                    return `<option value="${item.id}" ${selected}>${name}</option>`;
                                }).join('')}
                            </select>
                        `;

                        $container.append(`
                            <div class="form-group">
                                ${label}
                                ${select}
                            </div>
                        `);

                        $('.select2').select2({
                            dropdownParent: $('#editOrCreate .modal-content')
                        });
                    },
                    error: function (xhr) {
                        console.error('AJAX Error:', xhr);
                    }
                });
            } else {
                $('#dynamic_category_container').hide();
            }
        }

        $('#module_id').on('change', function () {
            loadCategories($(this).val());
        });

        let initialModuleId = $('#module_id').val();
        if (initialModuleId) {
            loadCategories(initialModuleId);
        }
    });
</script>

