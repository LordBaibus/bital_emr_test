<div class="modal fade" id="view-operative-technique-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">View Operative Technique</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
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
                        <h4 class="font-weight-bold"><u>OPERATIVE RECORD</u></h4>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Surgeon:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->surgeon }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">First Assistant Surgeon:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->first_assistant_surgeon }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Second Assistant Surgeon:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->second_assistant_surgeon }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Anesthesiologist:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->anesthesiologist }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Anesthesia:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->anesthesia }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase">Anesthesia Started:</span>
                            <span class="px-1 border-bottom border-dark">{{ Carbon\Carbon::parse($record->anesthesia_started)->format('h:i A') }}</span><br>

                            <span class="font-weight-bold text-uppercase">Anesthesia Ended:</span>
                            <span class="px-1 border-bottom border-dark">{{ Carbon\Carbon::parse($record->anesthesia_ended)->format('h:i A') }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Scrub Nurse:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->scrub_nurse }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase mr-2">Circulating Nurse:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->circulating_nurse }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase">Operation Started:</span>
                            <span class="px-1 border-bottom border-dark">{{ Carbon\Carbon::parse($record->operation_started)->format('h:i A') }}</span><br>

                            <span class="font-weight-bold text-uppercase">Operation Ended:</span>
                            <span class="px-1 border-bottom border-dark">{{ Carbon\Carbon::parse($record->operation_ended)->format('h:i A') }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase mr-2">Initial Operative Diagnosis:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->initial_operative_diagnosis }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase mr-2">Final Operative Diagnosis:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->final_operative_diagnosis }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase mr-2">Operation Performed:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->operation_performed }}</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-9">
                            <span class="font-weight-bold text-uppercase mr-2">Specimen:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->specimen }}</span>
                        </div>
                        <div class="col-sm-3">
                            <span class="font-weight-bold text-uppercase mr-2">For Histopath:</span><br>
                            <span class="border border-dark {{ $record->histopath === 'Yes' ? 'bg-primary' : '' }} px-2 mr-2"> </span><span class="mr-2">Yes</span>
                            <span class="border border-dark {{ $record->histopath === 'No' ? 'bg-primary' : '' }} px-2 mr-2"> </span><span>No</span>
                        </div>
                    </div>
                    <div class="row text-left">
                        <div class="col-sm-9">
                            <span class="font-weight-bold text-uppercase mr-2">Operative Technique and Findings:</span><br>
                            <span class="px-3 border-bottom border-dark text-wrap">{{ $record->operative_technique_and_findings }}</span>
                        </div>
                        <div class="col-sm-3">
                            <span class="font-weight-bold text-uppercase mr-2">Date Performed:</span><br>
                            <span class="px-3 border-bottom border-dark">{{ $record->date_performed }}</span><br>
                            <span class="border border-dark bg-primary px-2 mr-2"> </span><span class="mr-2 text-uppercase">Major</span><br>
                            <span class="border border-dark bg-light px-2 mr-2"> </span><span class="mr-2 text-uppercase">Medium</span><br>
                            <span class="border border-dark bg-light px-2 mr-2"> </span><span class="text-uppercase">Minor</span><br>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#operative-technique-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
                    <i class="fas fa-print px-1"></i>
                    Print
                </button>
                <button class="btn btn-danger btn-sm" data-dismiss="modal">
                    <i class="fas fa-times px-1"></i>
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

@include('patients.operative-techniques.document-template')