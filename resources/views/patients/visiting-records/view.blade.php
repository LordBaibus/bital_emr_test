<div class="modal fade" id="view-visiting-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->visit_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Name:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Age:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-2">
                        <span class="font-weight-bold">Address:</span>
                    </div>
                    <div class="col">
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h5 class="font-weight-bold"><u>VISITING RECORD</u></h5>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-sm-6 px-0">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Visit Date:</span>
                        </div>
                        <div class="col-sm-12">
                            <span class="border-bottom border-dark text-wrap px-2">{{ $record->visit_date->format('m/d/Y') }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6 px-0">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Next Visit:</span>
                        </div>
                        <div class="col-sm-12">
                            <span class="border-bottom border-dark text-wrap px-2">{{ $record->next_visit ? $record->next_visit->format('m/d/Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Subjective:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->subjective }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Objective:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->objective ? $record->objective : 'N/A' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Assessment:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->assessment ? $record->assessment : 'N/A' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Plan:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->plan ? $record->plan : 'N/A' }}</span>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-12">
                        <span class="font-weight-bold">Remarks:</span>
                    </div>
                    <div class="col-sm-12">
                        <span class="border-bottom border-dark text-wrap px-2">{{ $record->remarks ? $record->remarks : 'N/A' }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#visiting-record-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

@include('patients.visiting-records.document-template')