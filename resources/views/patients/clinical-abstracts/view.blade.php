<div class="modal fade" id="view-clinical-abstract-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title">{{ $record->abstract_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="d-flex justify-content-around">
                        <div style="text-align: center;">
                    @if($owner->left_logo==null)
             <img src="{{ asset('images/white.jpg') }}" width="100" height="100" style="border-radius: 70%;">
                    @else
              <img src="{{ asset('storage/' . $owner->left_logo) }}" width="100" height="100" style="border-radius: 50%;">
                    @endif
                </div>
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center;">
                    <h2 style="font-weight: bold; margin: 0;">{{$owner->first_name }} {{$owner->middle_name}} {{$owner->last_name}}</h2>
                    <p style="font-size: 1.3rem; margin: 0;">{{$owner->specialty }}</p>
                    <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
                        @php
                        $data = $owner->clinic;
                        $itemCount = count($data);
                    @endphp
                    @foreach (range(0, $itemCount - 1) as $index)
                        <div>
                                <span> {{ $owner->clinic ? $owner->clinic[$index] : ''}} Room( {{$owner->clinic ? $owner->room_number[$index] : ''}} ) {{$owner->clinic ? $owner->schedule[$index] : ''}}
                                </span>
                        </div>
                        @endforeach
                 
                </div>
             
                </div>
                <div style="text-align: center;">
                   
                
                    @if($owner->right_logo==null)
                    <img src="{{ asset('images/AlphamedLogo.png') }}" width="100" height="100" style="border-radius: 50%;">
                    @else
                  
                    <img src="{{ asset('storage/' . $owner->right_logo) }}" width="100" height="100" style="border-radius: 50%;">
                   
                    @endif
                </div>
                    </div>
                    <div class="row my-4 justify-content-center">
                        <h4 class="font-weight-bold"><u>CLINICAL ABSTRACT</u></h4>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <span class="font-weight-bold text-uppercase">Name:</span>
                            <div class="border-dark border-bottom px-2">{{ $patient->full_name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="font-weight-bold text-uppercase">Abstract #:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->abstract_number }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase">Gender:</span>
                            <div class="border-dark border-bottom px-2">{{ $patient->gender }}</div>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase">Age:</span>
                            <div class="border-dark border-bottom px-2">{{ $patient->age }}</div>
                        </div>
                        <div class="col-sm-4">
                            <span class="font-weight-bold text-uppercase">Birthdate:</span>
                            <div class="border-dark border-bottom px-2">{{ $patient->birthdate }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Address:</span>
                            <div class="border-dark border-bottom px-2">{{ $patient->address }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <span class="font-weight-bold text-uppercase">Date of Admission:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->date_of_admission }}</div>
                        </div>
                        <div class="col-sm-6">
                            <span class="font-weight-bold text-uppercase">Date of Discharge:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->date_of_discharge }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Attending Physician:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->attending_physician }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Chief Complaint/s:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->chief_complaint }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Admitting Diagnosis:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->admitting_diagnosis }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Medical History:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->medical_history }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Physical Findings:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->physical_findings }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Laboratory and Diagnostic Findings:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->laboratory_and_diagnostic_findings }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Medications:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->medications }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Final Diagnosis:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->final_diagnosis }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <span class="font-weight-bold text-uppercase">Final Disposition:</span>
                            <div class="border-dark border-bottom px-2">{{ $record->final_disposition }}</div>
                        </div>
                    </div>
                    <div class="row my-4 justify-content-end">
                        <div class="col-sm-4 text-center">
                            <div class="border-dark border-bottom px-2">{{ $record->attending_physician }}</div>
                            <div class="text-left">
                                <span class="font-weight-bold text-uppercase mt-2" style="font-size: 0.8rem;">License #:</span>
                                <span class="border-dark border-bottom px-2">{{ $record->license_number }}</span>
                            </div>
                            <span class="font-weight-bold text-uppercase mt-2" style="font-size: 0.8rem;">Attending Physician</span>
                        </div>
                    </div>
                    <div class="row my-2 justify-content-center">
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
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#clinical-abstract-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.clinical-abstracts.document-template')