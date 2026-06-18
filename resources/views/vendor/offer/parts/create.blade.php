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

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title') }} {{ trns('ar') }}</label>
                    <input type="text" class="form-control" name="title[ar]" id="title">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="title" class="form-control-label">{{ trns('title') }} {{ trns('en') }}</label>
                    <input type="text" class="form-control" name="title[en]" id="title">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }}
                        {{ trns('ar') }}</label>
                    <textarea rows="4" type="text" class="form-control" name="description[ar]" id="description"></textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }}
                        {{ trns('en') }}</label>
                    <textarea rows="4" type="text" class="form-control" name="description[en]" id="description"></textarea>
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="from" class="form-control-label">{{ trns('from') }}</label>
                    <input type="date" class="form-control" min="{{ $lastTo }}"  name="from"
                        id="from">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="to" class="form-control-label">{{ trns('to') }}</label>
                    <input type="date" class="form-control" min="{{ now()->format('Y-m-d') }}" name="to"
                        id="to">
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="discount" class="form-control-label">{{ trns('discount') }}</label>
                    <input type="number" min="0" class="form-control" name="discount" id="discount">
                </div>
            </div>

            <div class="col-6">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('module') }}</label>
                    <select class="form-control select2" name="module_id" id="module_id">
                        <option value="" selected>{{ trns('select') }}</option>
                        @foreach ($modules as $vendorModule)
                            <option value="{{ $vendorModule->module->id }}">{{ $vendorModule->module->name }}</option>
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


            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">{{ trns('close') }}</button>
                <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
            </div>
    </form>
</div>



<script>
    $('.dropify').dropify();
    $('#module_id, #model_id').select2({
        dropdownParent: $('#editOrCreate .modal-content')
    });
</script>

<script>
    $(document).ready(function() {

        $('#module_id').on('change', function() {
            var moduleId = $(this).val();

            if (moduleId) {
                $.ajax({
                    url: '{{ route('getCategoryModule') }}',
                    type: 'GET',
                    data: {
                        module_id: moduleId
                    },
                    success: function(response) {
                        let data = response.data;

                        $('#dynamic_category_container').show();

                        let $container = $('#dynamic_category_container');
                        $container.empty();

                        let label =
                            `<label for="model_id" class="form-control-label">${data.input_label}</label>`;
                        let select = `
             <input type="hidden" id="model_type" name="model_type" value="${data.model_type}">

                            <select name="model_id" id="model_id" class="form-control select2">
                                <option value="">{{ trns('select') }}</option>
                                ${
                                    data.items.map(item => {
                                        let name = item.name?.ar || item.name || 'No name';
                                        return `<option value="${item.id}">${name}</option>`;
                                    }).join('')
                                }
                            </select>
                        `;

                        $container.append(`
                            <div class="form-group">
                                ${label}
                                ${select}
                            </div>
                        `);

                        $('.select2').select2();
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr);
                    }
                });
            } else {
                $('#dynamic_category_container').hide();
            }

        });

    });
</script>
