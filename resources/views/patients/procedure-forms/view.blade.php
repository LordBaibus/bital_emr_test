<div class="modal fade" id="view-procedure-form-modal-{{$record->id}}" data-backdrop="static" data-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content text-left">
            <div class="modal-header bg-alphamed px-2 py-1 text-white align-items-center">
                <h5 class="modal-title"><i class="fas fa-print mx-2"></i>{{ $record->procedure_number }}</h5>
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
                        <h4 class="font-weight-bold"><u>PROCEDURE REPORT</u></h4>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-7 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Type of Procedure:</span><br>
                            <div class="{{ $record->type_of_procedure === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->type_of_procedure }}</div>
                        </div>
                        <div class="col-sm-5 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Procedure Number:</span>
                            <div class="{{ $record->procedure_number === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->procedure_number }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-7 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Name:</span>
                            <div class="{{ $patient->full_name === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $patient->full_name }}</div>
                        </div>
                        <div class="col-sm-5 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Date:</span>
                            <div class="{{ $record->date === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->date->format('m/d/Y') }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-4 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Gender:</span>
                            <div class="{{ $patient->gender === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $patient->gender }}</div>
                        </div>
                        <div class="col-sm-4 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Age:</span>
                            <div class="{{ $patient->age === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $patient->age }}</div>
                        </div>
                        <div class="col-sm-4 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Birthdate:</span>
                            <div class="{{ $patient->birthdate === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $patient->birthdate }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark">
                            <span class="font-weight-bold text-uppercase mr-2">Address:</span>
                            <div class="{{ $patient->address === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $patient->address }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Attending Physician:</span><br>
                            <div class="{{ $record->attending_physician === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->attending_physician }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Indication:</span><br>
                            <div class="{{ $record->indication === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->indication }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Findings:</span><br>
                            <div class="{{ $record->findings === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->findings }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Diagnosis:</span><br>
                            <div class="{{ $record->diagnosis === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->diagnosis }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Medications:</span><br>
                            <div class="{{ $record->medications === '' ? 'p-2' : 'px-3' }} text-wrap">{{ $record->medications }}</div>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-12 border-bottom border-dark ">
                            <span class="font-weight-bold text-uppercase mr-2">Images/Illustrations:</span><br>
                            <div class="{{ $record->images ? 'p-2' : 'px-3' }} text-wrap border border-dark" style="height: 400px; width: 100%; overflow: scroll;">
                                @if ($record->images)
                                    @foreach (explode('(ending)', rtrim($record->images, '(ending)')) as $image)
                                        <img src="{{$image}}" style="height: auto; width: 100%; margin-bottom: 10px; border: 5px solid black;">
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-1">
                <button onclick="$('#procedure-form-document-{{$record->id}}').print()" class="btn btn-success btn-sm">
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

@include('patients.procedure-forms.document-template')