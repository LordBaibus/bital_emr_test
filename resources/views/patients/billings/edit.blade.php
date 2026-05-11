<div class="modal fade" id="edit-billing-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Edit Billing</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body py-0">
                <div class="row g-2">
                    <div class="col-4 border-dark border-right p-2">
                        <div class="row justify-content-center">
                            <h4 class="font-weight-bold">BILLING CATALOG</h4>
                        </div>
                        <ul class="nav nav-pills mb-3" id="pills-tab-{{$record->id}}" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog active" id="pills-service-tab-{{$record->id}}" 
                                    data-toggle="pill" data-target="#pills-service-{{$record->id}}" type="button" 
                                    role="tab" aria-controls="pills-service-{{$record->id}}" aria-selected="true">
                                    Services
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link billing-catalog" id="pills-goods-tab-{{$record->id}}" data-toggle="pill" 
                                    data-target="#pills-goods-{{$record->id}}" type="button" role="tab" aria-controls="pills-goods-{{$record->id}}" 
                                    aria-selected="false">
                                    Goods
                                </button>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent-{{$record->id}}">
                            <div class="tab-pane show active" id="pills-service-{{$record->id}}" role="tabpanel" aria-labelledby="pills-service-tab-{{$record->id}}">

                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-services-{{$record->id}}">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Services
                                    </button>
                                </div>
                                <div class="row" style="max-height: 280px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped" id="service-table-{{$record->id}}">
                                        <thead class="bg-secondary">
                                            <tr>
                                                <th>Service Name</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane" id="pills-goods-{{$record->id}}" role="tabpanel" aria-labelledby="pills-goods-tab-{{$record->id}}">
                                
                                <div class="row justify-content-end mr-2 mb-2">
                                    <button class="btn btn-sm btn-dark" type="button" data-toggle="modal" data-target="#add-goods-{{$record->id}}">
                                        <i class="fas fa-plus mr-1"></i>
                                        Add Goods
                                    </button>
                                </div>
                                <div class="row" style="max-height: 280px; overflow-y: auto;">
                                    <table class="table table-sm table-borderless table-striped" id="goods-table-{{$record->id}}">
                                        <thead class="bg-secondary">
                                            <tr>
                                                <th>Goods Name</th>
                                                <th class="text-right">Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-8 p-2">
                        <div class="row px-2">
                            <h4><span class="font-weight-bold">BILLING DETAILS</span> of {{ $patient->full_name }}</h4>
                        </div>
                        <form id="edit-billing-form-{{$record->id}}" action="{{ route('billings.update', $record) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group row g-3 mb-0">
                                <div class="col px-0">
                                    <label for="clinic-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Clinic:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        {{-- <input type="text" id="clinic-{{$record->id}}" name="clinic" required 
                                        class="form-control @if($errors->has('store')) @error('clinic') is-invalid @enderror @endif" 
                                        placeholder="Clinic" value="{{ $errors->has('store') ? old('clinic') : $record->clinic }}"> --}}
                                        <select name="clinic" id="clinic-{{$record->id}}" class="form-control @if($errors->has('update')) @error('clinic') is-invalid @enderror @endif" required>
                                            <option disabled selected>Select clinic</option>
                                            @if ($owner)
                                                @foreach ($owner?->clinic as $item)
                                                    <option value="{{$item}}" @selected($errors->has('update') ? (old('clinic') === $item) : ($record->clinic === $item))>{{ $item }}</option>
                                                @endforeach
                                            @else
                                                <option disabled>No owner details yet, please add</option>
                                            @endif
                                        </select>
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-clinic-medical"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="date-billing-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Date of Transaction:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="date-billing-{{$record->id}}" name="date_of_transaction" required autocomplete="off" 
                                        class="form-control @if($errors->has('store')) @error('date') is-invalid @enderror @endif" 
                                        placeholder="mm/dd/yy" value="{{ $errors->has('store') ? old('date') : $record->date_of_transaction }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col px-0">
                                    <label for="attending_physician-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm py-0"><span class="text-danger">*</span> Attending Physician:</label>
                                    <div class="col-sm-12 input-group input-group-sm">
                                        <input type="text" id="attending_physician-{{$record->id}}" name="attending_physician" required 
                                        class="form-control @if($errors->has('store')) @error('attending_physician') is-invalid @enderror @endif" 
                                        placeholder="Attening Physician" value="{{ $errors->has('store') ? old('attending_physician') : $record->attending_physician }}">
                                        <div class="input-group-append">
                                            <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 mb-2 align-items-center">
                                <h6 class="m-0 font-weight-bold ml-2">PARTICULARS</h6>
                                <button class="btn btn-sm btn-dark ml-auto" type="button" onclick="editOpenParticularsModal({{$record->id}})">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Particulars
                                </button>
                            </div>
                            
                            <div class="row" style="max-height: 300px; overflow-y: auto;">

                                <table class="table table-sm table-borderless" id="particulars-table-{{$record->id}}">
                                    <thead class="bg-secondary" style="position: sticky; top: 0; z-index: 100;">
                                        <tr>
                                            <th>ITEMS</th>
                                            <th>DESCRIPTION</th>
                                            <th class="text-center">QTY</th>
                                            <th class="text-center">AMOUNT</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                    </tbody>
                                    <tfoot class="bg-light">
                                        <tr>
                                            <td class="font-weight-bold">TOTAL</td>
                                            <td></td>
                                            <td></td>
                                            <td id="total-{{$record->id}}" class="text-right font-weight-bold"></td>
                                            <td></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <div class="row my-2">
                                <button class="btn btn-sm btn-dark mx-2" type="button" onclick="openEditDiagnosisModal({{$record->id}})">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Diagnosis
                                </button>
                                <button class="btn btn-sm btn-dark mx-1" type="button" onclick="openEditRemarksModal({{$record->id}})">
                                    <i class="fas fa-plus mr-1"></i>
                                    Add Remarks
                                </button>
                            </div>

                            <div class="row g-2 mt-3">
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">DIAGNOSIS</h6>
                                    <p id="diagnosis-text-{{$record->id}}" class="my-1">{{ $record->diagnosis }}</p>
                                </div>
                                <div class="col px-2">
                                    <h6 class="m-0 font-weight-bold">REMARKS</h6>
                                    <p id="remarks-text-{{$record->id}}" class="my-1">{{ $record->remarks }}</p>
                                </div>
                            </div>

                            <input type="hidden" id="particulars-input-{{$record->id}}" name="particulars" value="">
                            <textarea class="d-none" id="diagnosis-input-{{$record->id}}" name="diagnosis" value=""></textarea>
                            <textarea class="d-none" id="remarks-input-{{$record->id}}" name="remarks" value=""></textarea>
                            <input type="hidden" name="patient" value="{{ $patient->id }}">


                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="sendUpdateBilling({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Save
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-services-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Service</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-name-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Service Name</label>
                        <input type="text" id="service-name-{{$record->id}}" class="form-control" placeholder="Service Name">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-name-error-{{$record->id}}"></span>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-description-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                        <input type="text" id="service-description-{{$record->id}}" class="form-control" placeholder="Description">
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <div class="col-sm-12 input-group input-group-sm">
                        <label for="service-amount-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                        <input type="text" id="service-amount-{{$record->id}}" class="form-control" placeholder="Price">
                    </div>
                    <span class="error invalid-feedback text-center" id="service-amount-error-{{$record->id}}"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddService({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-goods-{{$record->id}}" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Goods</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="add-goods-form">
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-name-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Goods Name</label>
                            <input type="text" id="goods-name-{{$record->id}}" class="form-control" placeholder="Goods Name">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-name-error-{{$record->id}}"></span>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-description-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm">Description</label>
                            <input type="text" id="goods-description-{{$record->id}}" class="form-control" placeholder="Description">
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <div class="col-sm-12 input-group input-group-sm">
                            <label for="goods-amount-{{$record->id}}" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">* </span>Price</label>
                            <input type="text" id="goods-amount-{{$record->id}}" class="form-control" placeholder="Price">
                        </div>
                        <span class="error invalid-feedback text-center" id="goods-amount-error-{{$record->id}}"></span>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddGoods({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="add-particulars-{{$record->id}}" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Particulars</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row justify-content-center">
                    <h4 class="font-weight-bold">BILLING CATALOG</h4>
                </div>
                <ul class="nav nav-pills mb-3" id="pills-tab-{{$record->id}}" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog active" id="pills-services-choice-tab-{{$record->id}}" 
                            data-toggle="pill" data-target="#pills-services-choice-{{$record->id}}" type="button" role="tab" 
                            aria-controls="pills-services-choice-{{$record->id}}" aria-selected="true">
                            Services
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link billing-catalog" id="pills-goods-choice-tab-{{$record->id}}" data-toggle="pill" 
                            data-target="#pills-goods-choice-{{$record->id}}" type="button" role="tab" aria-controls="pills-goods-choice-{{$record->id}}" 
                            aria-selected="false">
                            Goods
                        </button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent-{{$record->id}}">
                    <span class="error invalid-feedback my-1" id="particulars-feedback-{{$record->id}}"></span>
                    <div class="tab-pane show active" id="pills-services-choice-{{$record->id}}" role="tabpanel" aria-labelledby="pills-services-choice-{{$record->id}}-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-service-table-{{$record->id}}">
                                <thead class="bg-secondary">
                                    <tr>
                                        <th></th>
                                        <th>Service Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane" id="pills-goods-choice-{{$record->id}}" role="tabpanel" aria-labelledby="pills-goods-choice-{{$record->id}}-tab">
                        <div class="row">
                            <table class="table table-sm table-striped table-borderless" id="particulars-goods-table-{{$record->id}}">
                                <thead class="bg-secondary">
                                    <tr>
                                        <th></th>
                                        <th>Goods Name</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddParticulars({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-diagnosis-{{$record->id}}" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Diagnosis</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row px-2">
                    <label for="diagnosis-select-container-{{$record->id}}" class="col-form-label">Select Diagnosis to Add</label>

                    <input class="form-control form-control-sm" style="width: 100%;" type="text" name="diagnosisInput" id="diagnosis-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
<div class="suggestions" id="diagnosis-suggestions"></div>
<div id="diagnosis-error" style="display: none; color: red;"></div>

                   <!--<select id="diagnosis-select-container-{{$record->id}}" class="form-control form-control-sm" style="width: 100%;">-->
                   <!--     <option></option>-->
                   <!--     @if($patient->visitingRecords()->exists())-->
                   <!--         @foreach ($patient->visitingRecords()->latest()->get() as $value)-->
                   <!--             <option value="{{$value->assessment}}">{{ $value->assessment }}</option>-->
                   <!--         @endforeach-->
                   <!--     @endif-->
                   <!-- </select> -->
                    
                    <span class="error invalid-feedback text-center" id="diagnosis-error-select-{{$record->id}}"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddDiagnosis({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="add-remarks-{{$record->id}}" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">Add Remarks</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row px-2">
                    <label for="remarks-select-container-{{$record->id}}" class="col-form-label">Select Remarks to Add</label>
                    <input class="form-control form-control-sm" style="width: 100%;" type="text" name="remarksInput" id="remarks-{{$record->id}}" oninput="this.value = this.value.toUpperCase()" autocomplete="off">
                    <div class="remarks_data" id="remarks-suggestions"></div>
                    <div id="remarks-error" style="display: none; color: red;"></div>
                    
    
 
                    <!--<select id="remarks-select-container-{{$record->id}}" class="form-control form-control-sm" style="width: 100%;">-->
                    <!--    <option></option>-->
                    <!--    @if($patient->visitingRecords()->exists())-->
                    <!--        @foreach ($patient->visitingRecords()->latest()->get() as $value)-->
                    <!--            <option value="{{$value->remarks}}">{{ $value->remarks }}</option>-->
                    <!--        @endforeach-->
                    <!--    @endif-->
                    <!--</select> -->
                    <span class="error invalid-feedback text-center" id="remarks-error-select-{{$record->id}}"></span>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="editAddRemarks({{$record->id}})" class="btn btn-success btn-sm">
                    <i class="fas fa-check px-1"></i>
                    Add
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>
<script>
    // Convert the entire collection of diagnosis and remarks to JavaScript variables
    const diagnosisItems = @json($items->pluck('name'));
    const remarksItems = @json($items1->pluck('name'));

    // Function to process rows and display data in the table
    function populateRows(dataType, cellClass, previousItems) {
        document.querySelectorAll('tr').forEach((row, index) => {
            if (index === 0) return; // Skip the header

            const jsonData = previousItems[index - 1]; // Adjust index for header row
            if (jsonData) {
                try {
                    const dataArray = JSON.parse(jsonData);
                    const cell = row.querySelector(cellClass);
                    if (cell) {
                        cell.innerHTML = Array.isArray(dataArray) ? dataArray.join('<br>') : jsonData;
                    } else {
                        console.warn(`No element with class '${cellClass}' found in row ${index}`);
                    }
                } catch (e) {
                    console.error('Error parsing JSON:', e);
                }
            } else {
                console.warn(`No data found for row ${index}`);
            }
        });
    }

    // Process diagnosis and remarks rows
    populateRows('diagnosis', '.diagnosis-cell', diagnosisItems);
    populateRows('remarks', '.remarks-cell', remarksItems);

    // Get unique inputs for autocomplete suggestions
    const uniqueDiagnosisItems = [...new Set(diagnosisItems.flatMap(diagnosis => {
        try {
            return JSON.parse(diagnosis);
        } catch {
            return [];
        }
    }))];

    const uniqueRemarksItems = [...new Set(remarksItems.flatMap(remark => {
        try {
            return JSON.parse(remark);
        } catch {
            return [];
        }
    }))];

    // Function to show suggestions
    function displaySuggestions(inputField, suggestionsDiv, uniqueInputs) {
    suggestionsDiv.innerHTML = ''; // Clear previous suggestions
    const value = inputField.value.trim();
    if (!value) return;

    const filteredInputs = uniqueInputs.filter(input => input.toLowerCase().includes(value.toLowerCase()));

    if (filteredInputs.length > 0) {
        // If there are filtered inputs, display them
        filteredInputs.forEach(input => {
            const suggestionItem = document.createElement('div');
            suggestionItem.className = 'suggestion-item';
            suggestionItem.textContent = input;

            suggestionItem.addEventListener('click', () => {
                inputField.value = input;
                suggestionsDiv.innerHTML = ''; // Clear suggestions
            });

            suggestionsDiv.appendChild(suggestionItem);
        });
    } else {
        // If no results found, show the "No results" message
        const noResultsMessage = document.createElement('div');
        noResultsMessage.className = 'suggestion-item no-results';
        noResultsMessage.textContent = 'No results found. Could you please input in the references?';
        suggestionsDiv.appendChild(noResultsMessage);
    }
}


    // Add event listeners for input fields
    document.getElementById('diagnosis-{{$record->id}}').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('diagnosis-suggestions'), uniqueDiagnosisItems);
    });

    document.getElementById('remarks-{{$record->id}}').addEventListener('input', function() {
        displaySuggestions(this, document.getElementById('remarks-suggestions'), uniqueRemarksItems);
    });
</script>