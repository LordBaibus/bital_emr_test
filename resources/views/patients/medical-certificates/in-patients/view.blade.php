<div class="modal fade" id="view-in-patient-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->certificate_number }}</h5>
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
                    <h4 class="font-weight-bold"><u>MEDICAL CERTIFICATE</u></h4>
                </div>

                <div class="row justify-content-center">
                    <div class="col-8 text-right">
                        <span class="mr-2">Certificate No.</span> 
                        <span class="px-2 border-bottom border-dark">{{ $record->certificate_number }}</span>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-8">To Whom It May Concern,</div>
                </div>

                <div class="row justify-content-center mt-4">
                    <div class="col-7">
                        <p class="text-justify text-wrap">
                            This is to certify that <span class="border-bottom border-dark px-3">{{ $patient->full_name }}</span>, 
                            <span class="border-bottom border-dark px-3">{{ $patient->age }}</span>,
                            resident at <span class="border-bottom border-dark px-3">{{ $patient->address }}</span> was confined in this institution
                            from <span class="border-bottom border-dark px-3">{{ $record->date_of_admission->format('m/d/Y') }}</span>
                            to <span class="border-bottom border-dark px-3">{{ $record->date_of_discharge->format('m/d/Y') }}</span>
                            because of
                        </p>
                        <p class="text-justify text-wrap mb-0">
                            <span class="font-weight-bold text-uppercase">Diagnosis:</span>
                            <div class="border-bottom border-dark px-3">{{ $record->diagnosis }}</div>
                        </p>
                        <p class="text-justify text-wrap mb-0">
                            <span class="font-weight-bold text-uppercase">Operation:</span>
                            <div class="border-bottom border-dark px-3">{{ $record->operation }}</div>
                        </p>
                        <p class="text-justify text-wrap mb-0">
                            <span class="font-weight-bold text-uppercase">Remarks:</span>
                            <div class="border-bottom border-dark px-3">{{ $record->remarks }}</div>
                        </p>
                        <p class="text-justify text-wrap mt-5 mb-0">
                            This certification is issued upon the request of the patient
                            for whatever purpose/s it may serve
                            <span class="border-bottom border-dark px-3">{{ $record->disclaimer }}</span>
                        </p>
                    </div>
                </div>

                <div class="row mt-5 mb-2 justify-content-center">
                    <div style="font-size: 0.8rem;">
                        Greecity Medical Center clinic, Jose Abad Santos Avenue, CSFP; tel: 09429744142
                    </div>
                    <div style="font-size: 0.8rem;">
                        St. John Paul II Medical Center, Concepcion-Magalang Road, Magalang, Pampanga; tel: 09193168449
                    </div>
                    <div style="font-size: 0.8rem;">
                        Alphamed Building, MacArthur Highway, City of San Fernando; tel: 09429744142
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#in-patient-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.medical-certificates.in-patients.document-template')