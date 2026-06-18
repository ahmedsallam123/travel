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
                    <label for="description" class="form-control-label">{{ trns('description') }} {{ trns('ar') }}
                    </label>
                    <textarea rows="4" type="text" class="form-control" name="description[ar]" id="description"></textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('description') }} {{ trns('en') }}
                    </label>
                    <textarea rows="4" type="text" class="form-control" name="description[en]" id="description"></textarea>
                </div>
            </div>

            <div class="col-12">
                <div class="form-group">
                    <label for="description" class="form-control-label">{{ trns('rule') }}
                    </label>
                    <textarea rows="4" type="text" class="form-control" name="rule" id="rule"></textarea>
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('price') }}</label>
                    <input type="number" class="form-control" name="price" id="price">
                </div>
            </div>






            <div class="col-4">
                <div class="form-group">
                    <label for="price" class="form-control-label">{{ trns('discount') }}</label>
                    <input step="0.5" min="0" max="100" type="number" class="form-control" name="discount"
                        id="discount">
                </div>
            </div>
            <div class="col-4">
                <div class="form-group">
                    <label for="night_count" class="form-control-label">{{ trns('night_count') }}</label>
                    <input type="number" class="form-control" name="night_count" id="night_count" min="1">
                </div>
            </div>
            <hr>


            <div class="col-6">
                <button type="button" class="btn btn-primary mb-3" onclick="createDateInput()">
                    {{ trns('add_date') }}
                </button>
            </div>

            <div class="row" id="date-inputs-container"></div>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ trns('close') }}</button>
            <button type="submit" class="btn btn-primary" id="addButton">{{ trns('save') }}</button>
        </div>

    </form>
</div>



<script>
    $('.dropify').dropify();
</script>


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


    let usedDates = [];
    let tripCount = 1;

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
            13: '{{ trns('thirteenth') }}',
            14: '{{ trns('fourteenth') }}',
            15: '{{ trns('fifteenth') }}',
            16: '{{ trns('sixteenth') }}',
            17: '{{ trns('seventeenth') }}',
            18: '{{ trns('eighteenth') }}',
            19: '{{ trns('nineteenth') }}',
            20: '{{ trns('twentieth') }}',
            21: '{{ trns('twenty_first') }}',
            22: '{{ trns('twenty_second') }}',
            23: '{{ trns('twenty_third') }}',
            24: '{{ trns('twenty_fourth') }}',
            25: '{{ trns('twenty_fifth') }}',
            26: '{{ trns('twenty_sixth') }}',
            27: '{{ trns('twenty_seventh') }}',
            28: '{{ trns('twenty_eighth') }}',
            29: '{{ trns('twenty_ninth') }}',
            30: '{{ trns('thirtieth') }}',
            31: '{{ trns('thirty_first') }}'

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

        const today = new Date();
        input.min = today.toISOString().split('T')[0];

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
