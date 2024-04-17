<div class="modal fade" id="view-referral-form-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i> {{ $record->referral_number }}</h5>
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
                    <h4 class="font-weight-bold"><u>REFERRAL LETTER</u></h4>
                </div>
                <div class="row justify-content-center">
                    <div class="col-8">
                        <div class="row">
                            <div class="col-1">
                                <span>To:</span>
                            </div>
                            <div class="col-6">
                                <div class="border-bottom border-dark text-center">
                                    {{ $record->name_of_doctor }}
                                </div>
                                <div class="border-bottom border-dark text-center">
                                    {{ $record->specialty_of_doctor }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center mt-5">
                    <div class="col-8">
                        <p class="text-justify text-wrap">
                            Respectfully referring my patient, <span class="px-2 border-bottom border-dark">{{ $patient->full_name }}</span>,
                            <span class="px-2 border-bottom border-dark">{{ $patient->age }}</span>, <span class="px-2 border-bottom border-dark">{{ $patient->gender }}</span>,
                            for evaluation and co-management due to:
                            <div class="px-2 border-bottom border-dark text-wrap">{{ $record->symptoms }}</div>
                        </p>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-8">
                        <div class="row">
                            <div class="col-2">
                                <span>Impression:</span>
                            </div>
                            <div class="col-10">
                                <div class="px-2 border-bottom border-dark text-wrap">{{ $record->impression }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row justify-content-center my-3">
                    <div class="col-8">
                        <p>Others/Remarks:</p>
                        <div class="px-2 border-bottom border-dark text-wrap">
                            {{ $record->remarks }}
                        </div>
                    </div>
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

@include('patients.referral-forms.document-template')