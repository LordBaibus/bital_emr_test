<div class="modal fade" id="view-laboratory-record-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->record_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body pb-0">
                <div class="row g-3 justify-content-center">
                    <div class="col-auto">
                        <span class="font-weight-bold">Name:</span>
                        <span class="border-bottom border-dark text-wrap px-2"> {{ $patient->full_name }} </span>
                    </div>
                    <div class="col-auto">
                        <span class="font-weight-bold">Age:</span>
                        <span class="border-bottom border-dark text-wrap px-2">{{ $patient->age }}</span>
                    </div>
                    <div class="col">
                        <span class="font-weight-bold">Address:</span>
                        <span class="border-bottom border-dark px-2"> {{ $patient->address }} </span>
                    </div>
                </div>

                <div class="row mt-3 mb-1 justify-content-center">
                    <h5 class="font-weight-bold"><u>LABORATORY RECORD</u></h5>
                </div>

                <div class="row g-2 mb-0">
                    <div class="col-4">
                        <div class="row mb-2">
                            <div class="col-sm-12">
                                <span class="font-weight-bold">Entry Date:</span>
                            </div>
                            <div class="col-sm-12">
                                <span class="border-bottom border-dark text-wrap px-2">{{ $record->entry_date->format('m/d/Y') }}</span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-12">
                                <span class="font-weight-bold">Objective:</span>
                            </div>
                            <div class="col-sm-12">
                                <span class="border-bottom border-dark text-wrap px-2">{{ $record->result ? $record->result : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-8">
                        <div class="col-sm-12">
                            <span class="font-weight-bold">Image:</span>
                        </div>
                        <div class="col-sm-12">
                            <img src="{{ $record->laboratory_image }}" style="width: 100%; height: auto;">
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#laboratory-image-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.laboratory-records.document-template')