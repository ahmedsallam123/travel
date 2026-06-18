<div class="modal-body">

    @if ($statusMessage || $dateMessage)
        <div class="modal-body">
            @if ($statusMessage)
                <h1 class="text-center">{{ $statusMessage }}</h1>
            @endif
            @if ($dateMessage)
                <h1 class="text-center">{{ $dateMessage }}</h1>
            @endif
        </div>
    @else
        <form id="updateForm" method="POST" enctype="multipart/form-data" action="{{ $updateRoute }}">
            @csrf
            @method('PUT')
            <input type="hidden" value="{{ $obj->id }}" name="id">
            <div class="row">

                {{-- Image --}}
                <div class="col-12">
                    <div class="form-group">
                        <label for="image" class="form-control-label">{{ trns('image') }}</label>
                        <input type="file" class="dropify" name="image" id="image"
                            data-default-file="{{ $obj->image ? asset($obj->image) : asset('assets/uploads/empty.png') }}">
                    </div>
                </div>

                <div class="col-6">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('title') }} {{ trns('ar') }}</label>
                        <input type="text" class="form-control" name="title[ar]"
                            value="{{ $obj->getTranslation('title', 'ar') }}">
                    </div>
                </div>
                <div class="col-6">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('title') }} {{ trns('en') }}</label>
                        <input type="text" class="form-control" name="title[en]"
                            value="{{ $obj->getTranslation('title', 'en') }}">
                    </div>
                </div>


                <div class="col-12">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('description') }} {{ trns('ar') }}</label>
                        <textarea rows="4" class="form-control" name="description[ar]">{{ $obj->getTranslation('description', 'ar') }}</textarea>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('description') }} {{ trns('en') }}</label>
                        <textarea rows="4" class="form-control" name="description[en]">{{ $obj->getTranslation('description', 'en') }}</textarea>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="description" class="form-control-label">{{ trns('rule') }}
                        </label>
                        <textarea rows="4" type="text" class="form-control" name="rule" id="rule">{{ $obj->rule }}</textarea>
                    </div>
                </div>


                <div class="col-4">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('night_count') }}</label>
                        <input type="number" class="form-control" name="night_count" min="1"
                            value="{{ $obj->night_count }}">
                    </div>
                </div>


                <div class="col-4">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('price') }}</label>
                        <input type="number" class="form-control" name="price" value="{{ $obj->price }}">
                    </div>
                </div>


                <div class="col-4">
                    <div class="form-group">
                        <label class="form-control-label">{{ trns('discount') }}</label>
                        <input step="0.5" min="0" max="100" type="number" class="form-control" name="discount"
                            id="discount" value="{{ $obj->discount }}">
                    </div>
                </div>
            </div>


            <div class="col-6">
                <button type="button" class="btn btn-primary mb-3" onclick="createDateInput()">
                    {{ trns('add_date') }}
                </button>
            </div>

            <div class="row" id="date-inputs-container">
                @foreach ($obj->suitcaseTripDates as $index => $date)
                    <div class="row mb-3 align-items-end">
                        <input type="hidden" name="trip_ids[]" value="{{ $date->id }}">

                        <div class="col-md-5">
                            <label class="form-control-label">{{ trns('trip_date') }} {{ $index + 1 }}</label>
                            <input type="date" class="form-control" name="start_dates[]"
                                value="{{ $date->from }}">
                        </div>
                        <div class="col-md-5">
                            <label class="form-control-label">{{ trns('subscriber_count') }}</label>
                            <input type="number" class="form-control" name="subscriber_counts[]"
                                value="{{ $date->subscriber_count }}" min="1">
                        </div>
                        <div class="col-md-2 text-end">
                            <button type="button" class="btn btn-outline-danger"
                                onclick="this.closest('.row').remove()">🗑</button>
                        </div>
                    </div>
                @endforeach
            </div>




            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                    data-bs-dismiss="modal">{{ trns('close') }}</button>
                <button type="submit" class="btn btn-success" id="updateButton">{{ trns('update') }}</button>
            </div>
        </form>
    @endif

</div>


<script>
    $('.dropify').dropify();

    let usedDates = @json($obj->suitcaseTripDates->pluck('start_date'));
    let tripCount = {{ $obj->suitcaseTripDates->count() + 1 }};

    function getArabicTripOrder(number) {
        const map = {
            1: '{{ trns('first') }}',
            2: '{{ trns('second') }}',
            3: '{{ trns('third') }}',
            4: '{{ trns('fourth') }}',
            5: '{{ trns('fifth') }}',
            6: '{{ trns('sixth') }}',
            7: '{{ trns('seventh') }}',
            8: '{{ trns('eighth') }}',
            9: '{{ trns('ninth') }}',
            10: '{{ trns('tenth') }}',
            11: '{{ trns('eleventh') }}',
            12: '{{ trns('twelfth') }}',
        };
        return map[number] || number + '';
    }

    function createDateInput() {
        const container = document.getElementById("date-inputs-container");
        const colDiv = document.createElement("div");
        colDiv.className = "row mb-3 align-items-end";

        const dateCol = document.createElement("div");
        dateCol.className = "col-md-5";

        const label = document.createElement("label");
        label.className = "form-control-label";
        label.innerText = "{{ trns('trip_date') }} " + getArabicTripOrder(tripCount);

        const input = document.createElement("input");
        input.type = "date";
        input.className = "form-control";
        input.name = "start_dates[]";
        input.min = new Date().toISOString().split('T')[0];

        input.addEventListener("change", function() {
            const selected = this.value;
            if (usedDates.includes(selected)) {
                Swal.fire({
                    icon: 'error',
                    title: 'تاريخ مكرر',
                    text: 'هذا التاريخ تم اختياره بالفعل!',
                    confirmButtonText: 'حسناً'
                });
                this.value = '';
                return;
            }
            usedDates.push(selected);
        });

        dateCol.appendChild(label);
        dateCol.appendChild(input);

        const countCol = document.createElement("div");
        countCol.className = "col-md-5";

        const countLabel = document.createElement("label");
        countLabel.className = "form-control-label";
        countLabel.innerText = "{{ trns('subscriber_count') }}";

        const countInput = document.createElement("input");
        countInput.type = "number";
        countInput.className = "form-control";
        countInput.name = "subscriber_counts[]";
        countInput.min = 1;

        countCol.appendChild(countLabel);
        countCol.appendChild(countInput);

        const deleteCol = document.createElement("div");
        deleteCol.className = "col-md-2 text-end";

        const deleteBtn = document.createElement("button");
        deleteBtn.type = "button";
        deleteBtn.className = "btn btn-outline-danger";
        deleteBtn.innerHTML = "🗑";

        deleteBtn.addEventListener("click", function() {
            const dateValue = input.value;
            if (dateValue) {
                usedDates = usedDates.filter(d => d !== dateValue);
            }
            colDiv.remove();
        });

        deleteCol.appendChild(deleteBtn);

        colDiv.appendChild(dateCol);
        colDiv.appendChild(countCol);
        colDiv.appendChild(deleteCol);

        container.appendChild(colDiv);

        tripCount++;
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</script>
