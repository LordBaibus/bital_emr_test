<div class="modal fade" id="view-prescription-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->prescription_number }}</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="moda-body px-3">
                <div class="container px-0">
                    <div class="row g-3 justify-content-around align-items-center">
                        <div class="col-auto align-items-center ">
                            <img src="{{ $settings->logo1_image }}" width="100" height="100" style="border-radius: 50%;" >
                        </div>
                        <div class="col-auto text-center align-items-center pt-3">
                            <h4 class="my-0" style="font-weight: bold">{{ strtoupper($settings->header_report['header_title']) }}</h4>
                            <p class="my-0" style="font-size: 1.2rem;">{{ $settings->header_report['header_sub'] }}</p>
                            <div style="margin-top: 15px; font-size: 1rem; text-align: center;">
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
                        <div class="col-auto align-items-center">
                            <img src="{{ $settings->logo2_image }}" width="100" height="100" style="border-radius: 50%;">
                        </div>
                    </div>

                    <div class="row justify-content-center align-items-center mt-3 mb-1">
                        <h5 class="my-0" style="font-weight: bold;">Prescription</h5>
                    </div>

                    <div class="row g-4 justify-content-center align-items-center my-2">
                        <div class="col-4 m-0">
                            <p class="my-0">Patient name: <span style="font-weight: bold">{{ strtoupper($patient->full_name) }}</span></p>
                        </div>
                        <div class="col m-0">
                            <p class="my-0">Age: {{ $patient->age }}</p>
                        </div>
                        <div class="col m-0">
                            <p class="my-0">Sex: {{ $patient->gender }}</p>
                        </div>
                        <div class="col m-0">
                            <p class="my-0">Date: {{ $record->date_prescribed->format('m/d/Y') }}</p>
                        </div>
                    </div>

                    <div class="container my-2 px-0">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th style="width: 35%;">MEDICATION</th>
                                    <th style="width: 5%;">QTY</th>
                                    <th style="width: 5%;">AM</th>
                                    <th style="width: 5%;">NN</th>
                                    <th style="width: 5%;">PM</th>
                                    <th style="width: 10%;">BEDTIME</th>
                                    <th style="width: 35%;">REMARKS</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 0.9rem;">
                                @foreach ($record->medication as $index => $data)
                                    <tr>
                                        <td>{{ $data ? $data : '' }}</td>
                                        <td>{{ $record->quantity ? $record->quantity[$index] : 0 }}</td>
                                        <td>{{ $record->am ? $record->am[$index] : 0 }}</td>
                                        <td>{{ $record->nn ? $record->nn[$index] : 0 }}</td>
                                        <td>{{ $record->pm ? $record->pm[$index] : 0 }}</td>
                                        <td>{{ $record->bedtime ? $record->bedtime[$index] : 0 }}</td>
                                        <td>{{ $record->remarks ? $record->remarks[$index] : '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="row g-2 justify-content-between my-3">
                        <div class="col" style="text-align: left; font-size: 0.7rem;">
                            <p class="my-0"><span style="font-weight: bold;">Note:</span> Do not change prescribed brand without my consent.</p>
                            <p class="my-0">Next Appointment on: {{ $record->appointment_date ? $record->appointment_date->format('m/d/Y') : ''}} </p>
                        </div>
                        <div class="col">
                            <div class="card px-5" style="width: auto; float: right;">
                                <div class="card-body m-0 py-2 px-0" style="font-size: 0.7rem;">
                                    <h6 class="my-0" style="font-size: 0.7rem; font-weight: bold;">{{ $settings->stamp_information['stamp_title']}}</h6>
                                    <p class="my-0">{{ $settings->stamp_information['stamp_info'] }}</p>
                                    <p class="my-0">PRC License # {{ $settings->stamp_information['prc_license'] }}</p>
                                    <p class="my-0">PHIC Acrreditation # {{ $settings->stamp_information['phic_accreditation'] }}</p>
                                    <p class="my-0">PTR # {{ $settings->stamp_information['ptr'] }}</p>
                                    <p class="my-0">S2 # {{ $settings->stamp_information['s2'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#prescription-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.prescriptions.document-template')