<div class="modal fade" id="view-medical-clearance-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i> {{ $record->clearance_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-around">
                    <div class="text-center">
                        <img src="{{ $settings->logo1_image }}" width="100" height="100" class="rounded-circle">
                    </div>
                    <div class="text-center d-flex flex-column justify-content-center">
                        <h4 class="font-weight-bold m-0">{{ strtoupper($settings->header_report['header_title']) }}</h4>
                        <h5 class="font-weight-bold m-0">{{ $settings->header_report['header_sub'] }}</h5>
                        <div class="mt-2 text-center">
                            <div>
                                <span>Greencity Medical Center (room 29) Mon-Wed-Fri 2-5pm</span>
                            </div>
                            <div>
                                <span>St. John Paul II Medical Center (OPD) every Tues 3-5pm</span>
                            </div>
                            <div>
                                <span>Alphamed Building - every Thurs 3-5pm</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <img src="{{ $settings->logo2_image }}" width="100" height="100" class="rounded-circle">
                    </div>
                </div>
                <div class="row my-4 justify-content-center">
                    <h4 class="font-weight-bold"><u>MEDICAL CLEARANCE</u></h4>
                </div>
                
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#referral-form-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.medical-clearances.document-template')