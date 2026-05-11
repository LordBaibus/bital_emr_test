@extends('layouts.main')

@section('content')
<!-- Page Header -->
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-users px-2"></i>{{ __('Patient Information') }}</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">
                            {{ __('Dashboard') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('patients.index') }}">
                            {{ __('Patients') }}
                        </a>
                    </li>
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'patients/index') ? 'active' : ''}}">
                        {{ __('Edit Patient') }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Page Content -->
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
                    <div class="card-header py-2">
                        <span class="font-weight-bold"><span class="text-success">General Information</span></span>
                    </div>
                    <div class="card-body">
                        <form id="edit-patient-form" action="{{ route('patients.update', $patient) }}" method="POST" onsubmit="appendOthers()">
                            @csrf
                            @method('put')
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-user mr-2"></i> Patient Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="first_name" class="col-sm-3 col-form-label col-form-label-sm"><span class="text-danger">*</span>First Name</label>
                                                <div class="col-sm-7 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="first_name" name="first_name" required class="form-control @if($errors->has('update')) @error('first_name') is-invalid @enderror @endif" placeholder="First Name" value="{{ $errors->has('update') ? old('first_name') : $patient->first_name }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="middle_name" class="col-sm-3 col-form-label col-form-label-sm">Middle Name</label>
                                                <div class="col-sm-7 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="middle_name" name="middle_name" class="form-control @if($errors->has('update')) @error('middle_name') is-invalid @enderror @endif" placeholder="Middle Name" value="{{ $errors->has('update') ? old('middle_name') : $patient->middle_name }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="last_name" class="col-sm-3 col-form-label col-form-label-sm "><span class="text-danger">*</span>Last Name</label>
                                                <div class="col-sm-7 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="last_name" name="last_name" required class="form-control @if($errors->has('update')) @error('last_name') is-invalid @enderror @endif" placeholder="Last Name" value="{{ $errors->has('update') ? old('last_name') : $patient->last_name }}">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Personal Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="birthdate" class="col-sm-3 col-form-label col-form-label-sm"> <span class="text-danger">*</span> Birthdate</label>
                                                <div class="col-sm-9 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-calendar mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="birthdate" name="birthdate" required class="form-control @if($errors->has('update')) @error('birthdate') is-invalid @enderror @endif" value="{{ $errors->has('update') ? old('birthdate') : $patient->birthdate }}" autocomplete="off">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="gender" class="col-sm-3 col-form-label col-form-label-sm"> <span class="text-danger">*</span> Gender</label>
                                                <div class="col-sm-4 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <select id="gender" name="gender" required class="form-control @if($errors->has('update')) @error('gender') is-invalid @enderror @endif">
                                                        <option disabled value="">Select</option>
                                                        <option @selected($errors->has('update') ? (old('gender') === 'Male') : ($patient->gender === 'Male')) value="Male">Male</option>
                                                        <option @selected($errors->has('update') ? (old('gender') === 'Female') : ($patient->gender === 'Female')) value="Female">Female</option>
                                                    </select>
                                                    
                                                </div>
    
                                                <label for="height" class="col-sm-2 col-form-label col-form-label-sm">Height</label>
                                                <div class="col-sm-3 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="height" name="height" class="form-control @if($errors->has('update')) @error('height') is-invalid @enderror @endif" placeholder="Height" value="{{ $errors->has('update') ? old('height') : $patient->height }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="civil_status" class="col-sm-3 col-form-label col-form-label-sm"> <span class="text-danger">*</span> Civil Status</label>
                                                <div class="col-sm-4 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <select id="civil_status" name="civil_status" class="form-control @if($errors->has('update')) @error('civil_status') is-invalid @enderror @endif">
                                                        <option disabled selected value="">Select</option>
                                                        <option @selected($errors->has('update') ? (old('civil_status') === 'Single') : ($patient->civil_status === 'Single')) value="Single">Single</option>
                                                        <option @selected($errors->has('update') ? (old('civil_status') === 'Married') : ($patient->civil_status === 'Married')) value="Married">Married</option>
                                                        <option @selected($errors->has('update') ? (old('civil_status') === 'Widow') : ($patient->civil_status === 'Widow')) value="Widow">Widow</option>
                                                        <option @selected($errors->has('update') ? (old('civil_status') === 'Others') : ($patient->civil_status === 'Others')) value="Others">Others</option>
                                                    </select>
                                                    
                                                </div>
    
                                                <label for="weight" class="col-sm-2 col-form-label col-form-label-sm">Weight</label>
                                                <div class="col-sm-3 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="weight" name="weight" class="form-control @if($errors->has('update')) @error('weight') is-invalid @enderror @endif" placeholder="Weight" value="{{ $errors->has('update') ? old('weight') : $patient->weight }}">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- /.row -->
    
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-home mr-2"></i> Address Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="address" class="col-sm-12 col-form-label col-form-label-sm">Address</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-paper-plane mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="address" name="address" class="form-control @if($errors->has('update')) @error('address') is-invalid @enderror @endif" placeholder="Address" value="{{ $errors->has('update') ? old('address') : $patient->address }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="notes" class="col-sm-12 col-form-label col-form-label-sm">Notes</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="notes" name="notes" class="form-control @if($errors->has('update')) @error('notes') is-invalid @enderror @endif" placeholder="Notes" value="{{ $errors->has('update') ? old('notes') : $patient->notes }}">
                                                    
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-phone mr-2"></i> Contact Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="mobile" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Mobile #</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-mobile mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="mobile" name="mobile" required maxlength="11" class="form-control @if($errors->has('update')) @error('mobile') is-invalid @enderror @endif" placeholder="Mobile Number" value="{{ $errors->has('update') ? old('mobile') : $patient->mobile }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="telephone" class="col-sm-12 col-form-label col-form-label-sm">Telephone #</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                    </div>
                                                    <input type="text" id="telephone" name="telephone" class="form-control @if($errors->has('update')) @error('telephone') is-invalid @enderror @endif" placeholder="Telephone Number" value="{{ $errors->has('update') ? old('telephone') : $patient->telephone }}">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-phone mr-2"></i> Type of Transaction</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="type_of_transaction" class="col-sm-12 col-form-label col-form-label-sm"><span class="text-danger">*</span>Type of Transaction</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <select id="type_of_transaction" name="type_of_transaction" required onchange="typeOfTransaction()" class="form-control @if($errors->has('update')) @error('type_of_transaction') is-invalid @enderror @endif">
                                                        <option disabled selected value="">Select</option>
                                                        <option @selected($errors->has('update') ? (old('type_of_transaction') === 'NC') : ($patient->type_of_transaction === 'NC')) value="NC">NC</option>
                                                        <option @selected($errors->has('update') ? (old('type_of_transaction') === 'GCash') : ($patient->type_of_transaction === 'GCash')) value="GCash">GCash</option>
                                                        <option @selected($errors->has('update') ? (old('type_of_transaction') === 'Cash') : ($patient->type_of_transaction === 'Cash')) value="Cash">Cash</option>
                                                        @foreach($typeOfTransaction as $item)
                                                            <option @selected($errors->has('update') ? (old('type_of_transaction') === $item) : ($patient->type_of_transaction === $item)) value="{{$item}}">{{$item}}</option>
                                                        @endforeach
                                                        <option @selected($errors->has('update') ? (old('type_of_transaction') === 'HMO') : ($patient->type_of_transaction === 'HMO')) value="HMO">HMO</option>
                                                    </select>
                                            
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <div class="col-lg-6 col-sm-12">
                                                    <label for="type_of_transaction" class="col-sm-12 col-form-label col-form-label-sm text-muted">HMO </label>
                                                    <div class="col-sm-12 input-group input-group-sm">
                                                        <input type="text" id="hmo_option" name="type_of_transaction" class="form-control" 
                                                            {{ in_array($patient->type_of_transaction, ['NC', 'Cash', 'GCash']) ? 'disabled' : '' }} 
                                                            value="{{ in_array($patient->type_of_transaction, ['NC', 'Cash', 'GCash']) ? '' : $patient->type_of_transaction }}" >
                                                    </div>
                                                </div>
                                                <div class="col-lg-6 col-sm-12">
                                                    <label for="card_number" class="col-sm-12 col-form-label col-form-label-sm text-muted">Card Number </label>
                                                    <div class="col-sm-12 input-group input-group-sm">
                                                        <input type="text" id="card_number" name="card_number" class="form-control" 
                                                            {{ in_array($patient->type_of_transaction, ['NC', 'Cash', 'GCash']) ? 'disabled' : '' }} 
                                                            value="{{ in_array($patient->type_of_transaction, ['NC', 'Cash', 'GCash']) ? '' : $patient->card_number }}" >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
    
                                
                            </div><!-- /.row -->

                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-user-md mr-2"></i> Physician Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="referring_physician" class="col-sm-12 col-form-label col-form-label-sm">Referring Physician</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="referring_physician" name="referring_physician" class="form-control @if($errors->has('update')) @error('referring_physician') is-invalid @enderror @endif" placeholder="Referring Physician" value="{{ $errors->has('update') ? old('referring_physician') : $patient->referring_physician }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="primary_care_physician" class="col-sm-12 col-form-label col-form-label-sm">Primary Care Physician</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="primary_care_physician" name="primary_care_physician" class="form-control @if($errors->has('update')) @error('primary_care_physician') is-invalid @enderror @endif" placeholder="Primary Care Physician" value="{{ $errors->has('update') ? old('primary_care_physician') : $patient->primary_care_physician }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="referring_institution" class="col-sm-12 col-form-label col-form-label-sm">Referring Institution</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="referring_institution" name="referring_institution" class="form-control @if($errors->has('update')) @error('referring_institution') is-invalid @enderror @endif" placeholder="Referring Institution" value="{{ $errors->has('update') ? old('referring_institution') : $patient->referring_institution }}">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-user mr-2"></i> Guardian Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="guardian_name" class="col-sm-12 col-form-label col-form-label-sm">Guardian Name</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="guardian_name" name="guardian_name" class="form-control @if($errors->has('update')) @error('guardian_name') is-invalid @enderror @endif" placeholder="Guardian Name" value="{{ $errors->has('update') ? old('guardian_name') : $patient->guardian_name }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="relationship" class="col-sm-12 col-form-label col-form-label-sm">Relationship</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-user mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="relationship" name="relationship" class="form-control @if($errors->has('update')) @error('relationship') is-invalid @enderror @endif" placeholder="Relationship" value="{{ $errors->has('update') ? old('relationship') : $patient->relationship }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="guardian_address" class="col-sm-12 col-form-label col-form-label-sm">Guardian Address</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-paper-plane mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="guardian_address" name="guardian_address" class="form-control @if($errors->has('update')) @error('guardian_address') is-invalid @enderror @endif" placeholder="Guardian Address" value="{{ $errors->has('update') ? old('guardian_address') : $patient->guardian_address }}">
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-4">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-building mr-2"></i> Work Information</span>
                                        </div>
                                        <div class="card-body py-2">
                                            <div class="form-group row mb-1">
                                                <label for="occupation" class="col-sm-12 col-form-label col-form-label-sm">Occupation</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="occupation" name="occupation" class="form-control @if($errors->has('update')) @error('occupation') is-invalid @enderror @endif" placeholder="Occupation" value="{{ $errors->has('update') ? old('occupation') : $patient->occupation }}">
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group row mb-1">
                                                <label for="company_name" class="col-sm-12 col-form-label col-form-label-sm">Company Name</label>
                                                <div class="col-sm-12 input-group input-group-sm">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                    </div>
                                                    <input type="text" id="company_name" name="company_name" class="form-control @if($errors->has('update')) @error('company_name') is-invalid @enderror @endif" placeholder="Company Name" value="{{ $errors->has('update') ? old('company_name') : $patient->company_name }}">
                                                    
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card card-outline card-alphamed">
                                <div class="card-header py-2">
                                    <span class="font-weight-bold"><span class="text-success">Medical Information</span></span>
                                </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Past Medical History</span>
                                            <div class="fixed-button-container text-right">
                                                <button onclick="addNewRow()" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Add Row
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                                   
                                                        {{-- <input type="text" id="pastmedical" name="pastmedical[0]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted" value="{{ $errors->has('update') ? old('company_name') : $patient->company_name }}"> --}}
                                                      
                                                        @php
                                                        // Ensure $data is an array and get the keys
                                                        $data =  $patient->pastmedical ?? [];
                                                        $keys = array_keys($data);
                                                    @endphp
                                                
                                                    @foreach ($keys as $index)
                                                    
                                                        <tr id="edited_row{{ $loop->iteration }}">
                                                            <td>
                                                                <div class=" input-group input-group-sm">
                                                 
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                </div>
                                                            
                                                                <input type="text" id="pastmedical" name="pastmedical[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{  $patient->pastmedical[$index] }}">
</div>
                                                            </td>
                                                            
                                                        </tr>
                                                    @endforeach

                                                     
                                                    
                                                   
                                                </div>
                                            </div>
                                        </div>
                                     
                                    </div>
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Vaccination History</span>
                                                
                                            <div class="fixed-button-container text-right">
                                                <button onclick="addNewRow1()" class="btn btn-primary btn-sm">
                                                    <i class="fas fa-plus-circle"></i>
                                                    Add Row
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container1" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                                  
                                                        @php
                                                        // Ensure $data is an array and get the keys
                                                        $data =  $patient->vaccination ?? [];
                                                        $keys = array_keys($data);
                                                    @endphp
                                                
                                                    @foreach ($keys as $index)
                                                        <tr id="edited_row{{ $loop->iteration }}">
                                                            <td>
                                                                <div class=" input-group input-group-sm">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                    </div>
                                                                <input type="text" id="vaccination" name="vaccination[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->vaccination[$index] }}">
                                                            </div>
                                                            </td>
                                                            
                                                        </tr>
                                                    @endforeach
                                                     
                                               
                                                   
                                                </div>
                                            </div>
                                        </div>
                                     
                                    </div>
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Medication History</span>
                                       

                                                 
                                                <div class="fixed-button-container text-right">
                                                    <button onclick="addNewRow2()" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Row
                                                    </button>
                                                </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container2" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                                  
                                                        
                                                        @php
                                                        // Ensure $data is an array and get the keys
                                                        $data =  $patient->drug ?? [];
                                                        $keys = array_keys($data);
                                                    @endphp
                                              
                                                    @foreach ($keys as $index)
                                                        <tr id="edited_row{{ $loop->iteration }}">
                                                            <td>
                                                                <div class=" input-group input-group-sm">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                    </div>
                                                                <input type="text" id="drug" name="drug[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->drug[$index] }}">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                </div>
                                                                <input type="text" id="dosage" name="dosage[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->dosage[$index] }}">
                                                            </div>
                                                            </td>
                                                            
                                                        </tr>
                                                    @endforeach
                                                      
                                           
                                                    </div>
                                                   
                                                </div>
                                            </div>
                                     
                                     
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Medical Exposure</span>
                                                <div class="fixed-button-container text-right">
                                                    <button onclick="addNewRow3()" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Row
                                                    </button>
                                                </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container3" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                                 
                                                        {{-- <input type="text" id="medical" name="medical[0]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->company_name }}"> --}}
                                                        {{-- <input type="text" id="medicalexposure" name="medicalexposure" required class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted" value="{{ $errors->has('store') ? old('first_name') : '' }}"> --}}
                                                        @php
                                                        // Ensure $data is an array and get the keys
                                                        $data =  $patient->medical ?? [];
                                                        $keys = array_keys($data);
                                                    @endphp
                                                
                                                    @foreach ($keys as $index)
                                                        <tr id="edited_row{{ $loop->iteration }}">
                                                            <td>
                                                                <div class=" input-group input-group-sm">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                    </div>
                                                                <input type="text" id="medical" name="medical[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->medical[$index] }}">
                                                            </div>
                                                            </td>
                                                            
                                                        </tr>
                                                    @endforeach
                                                   
                                                   
                                                </div>
                                            </div>
                                        </div>
                                     
                                    </div>
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> OB/GYN History</span>
                                     
                                                <div class="fixed-button-container text-right">
                                                    <button onclick="addNewRow4()" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Row
                                                    </button>
                                                </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container4" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                            
                                                      
                                                        @php
                                                        // Ensure $data is an array and get the keys
                                                        $data =  $patient->obgyn ?? [];
                                                        $keys = array_keys($data);
                                                    @endphp
                                                
                                                    @foreach ($keys as $index)
                                                        <tr id="edited_row{{ $loop->iteration }}">
                                                            <td>
                                                                <div class=" input-group input-group-sm">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                    </div>
                                                                <input type="text" id="obgyn" name="obgyn[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->obgyn[$index] }}">
                                                            </div>
                                                            </td>
                                                            
                                                        </tr>
                                                    @endforeach
                                                   
                                                   
                                                </div>
                                            </div>
                                        </div>
                                     
                                    </div>
                                    <div class="card">
                                        <div class="card-header py-1 bg-light">
                                            <span class="font-weight-bold"><i class="fas fa-list mr-2"></i> Others</span>
                                        

                                                <div class="fixed-button-container text-right">
                                                    <button onclick="addNewRow5()" class="btn btn-primary btn-sm">
                                                        <i class="fas fa-plus-circle"></i>
                                                        Add Row
                                                    </button>
                                                </div>
                                        </div>
                                        <div class="card-body py-2">
                                            <div id="row-container5" class="col-sm-12">
                                                <div class="form-group row mb-1">
                                               
                                                        {{-- <input type="text" id="others" name="others" required class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted" value="{{ $errors->has('store') ? old('first_name') : '' }}"> --}}
                                                        
                                                        <tbody>
                                                
                                                            @php
                                                                // Ensure $data is an array and get the keys
                                                                $data =  $patient->others ?? [];
                                                                $keys = array_keys($data);
                                                            @endphp
                                                        
                                                            @foreach ($keys as $index)
                                                                <tr id="edited_row{{ $loop->iteration }}">
                                                                    <td>
                                                                        <div class=" input-group input-group-sm">
                                                                            <div class="input-group-prepend">
                                                                                <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                                                                            </div>
                                                                        <input type="text" id="others" name="others[{{ $loop->iteration }}]"  class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="Noted"  value="{{ $errors->has('update') ? old('company_name') : $patient->others[$index] }}">
     
                                                                    </div>
                                                                    </td>
                                                                    
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                   
                                                   
                                                </div>
                                            </div>
                                        </div>
                                     
                                    </div>

                                    
                                </div>
                               
                                </div>
                                




                                </div>
                               
                            
                            

                            <input type="hidden" name="previousUrl" value="{{ url()->previous() }}">

                        </form>
                    </div>

                    <div class="card-footer py-2 d-flex justify-content-end align-items-center">
                        <button type="submit" class="btn btn-success btn-sm px-3 mx-2" form="edit-patient-form">
                            <i class="fas fa-check pr-2"></i>
                            Save
                        </button>
                        <a href="{{ route('patients.index') }}" class="btn btn-danger btn-sm px-3 mx-2" form="new-patient-form">
                            <i class="fas fa-times pr-2"></i>
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection {{-- / content section --}}
<style>

    .fixed-button-container {
        position: relative; /* Ensure it's relative to its normal position */
        margin-top: -21px; /* Adjust as needed for desktop */
      
    }
    
    
    @media (max-width: 1200px) {
        .fixed-button-container {
            margin-top: -20px; /* Adjust for medium-sized screens */
    
        }
        .form-control{
        width: 90px;
    }
    }
    
    @media (max-width: 992px) {
        .fixed-button-container {
            margin-top: -20px; /* Adjust for medium-sized screens */
           
        }
    
    }
    
    @media (max-width: 768px) {
        .fixed-button-container {
            margin-top: 0; 
            height: 20px;/* Remove negative margin on smaller screens */
            margin-left: -30px; /* Remove left margin on smaller screens */
            position: absolute; /* Use absolute positioning if needed */
            width: 100%; /* Make button container full width */
            margin-top: -10px; /* Adjust for medium-sized screens */
            text-align: center; /* Center the button */
        }
        .btn-group-sm>.btn, .btn-sm {
        padding: .25rem .5rem;
        font-size: .875rem;
        line-height: 1.5;
        border-radius: .2rem;
        margin-top: -43px; 
        margin-left: 10px;
    }
      
    }
    
    @media (max-width: 576px) {
        .fixed-button-container {
            font-size: 12px; /* Adjust font size for very small screens */
        }
    
    }
    </style>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        // Initialize row index counter
        let rowIndex = 1;
    
        function addNewRow() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="pastmedical" name="pastmedical[${rowIndex}]" required class="form-control" placeholder="Noted">
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }
        function addNewRow1() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container1');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="vaccination" name="vaccination[${rowIndex}]" required class="form-control" placeholder="Noted">
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }
        function addNewRow2() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container2');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="drug" name="drug[${rowIndex}]" required class="form-control" placeholder="Drug">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="dosage" name="dosage[${rowIndex}]" required class="form-control" placeholder="Dosage">
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }
        function addNewRow3() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container3');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="medical" name="medical[${rowIndex}]" required class="form-control" placeholder="Noted">
                   
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }
      
        function addNewRow4() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container4');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="obgyn" name="obgyn[${rowIndex}]" required class="form-control" placeholder="Noted">
                   
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }function addNewRow5() {
            // Get the container where new rows will be added
            const container = document.getElementById('row-container5');
    
            // Create a new div element to hold the new row
            const newRow = document.createElement('div');
            newRow.classList.add('form-group', 'row', 'mb-1');
            newRow.innerHTML = `
                <div class="input-group input-group-sm">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="fas fa-file mx-1"></i></span>
                    </div>
                    <input type="text" id="others" name="others[${rowIndex}]" required class="form-control" placeholder="Noted">
                   
                </div>
            `;
    
            // Append the new row to the container
            container.appendChild(newRow);
    
            // Increment the row index for the next addition
            rowIndex++;
        }
    </script>



@section('scripts')

@if($errors->has('update'))
<script type="module">
    
    Toast.fire({
        icon: "error",
        title: "Please fill all invalid inputs!"
    })
</script>


<script>
    let oldInput = `{{ old('type_of_transaction')}}`
    const select = document.querySelector('#type_of_transaction')
    let hmoInput = document.querySelector('#hmo_option')

    if(oldInput.includes('-hmo')) {
        console.log(oldInput)
        select.options[select.length - 1].setAttribute('selected', '')
        hmoInput.removeAttribute('disabled')
        hmoInput.value = oldInput.replace('-hmo', '')
    }
</script>
@endif


<script>
    function typeOfTransaction() {
        if($('#type_of_transaction').val() === 'HMO') {
            $('#hmo_option').removeAttr('disabled')
            $('#card_number').removeAttr('disabled')
            $('#hmo_option').focus()
        }else  if($('#type_of_transaction').val() === 'NC') {
            $('#hmo_option').attr('disabled', 'disabled')
            $('#card_number').attr('disabled', 'disabled')
            $('#hmo_option').val('')
        }else  if($('#type_of_transaction').val() === 'GCash') {
            $('#hmo_option').attr('disabled', 'disabled')
            $('#card_number').attr('disabled', 'disabled')
            $('#hmo_option').val('')
        }else  if($('#type_of_transaction').val() === 'Cash') {
            $('#hmo_option').attr('disabled', 'disabled')
            $('#card_number').attr('disabled', 'disabled')
            $('#hmo_option').val('')
        }
        else {
            $('#hmo_option').removeAttr('disabled')
            $('#card_number').removeAttr('disabled')
            $('#hmo_option').focus()
        }
    }
    
    function appendOthers() {
        $('#hmo_option').val(function(){
            return this.value + '-hmo'
        })
    }

</script>

<script type="module">
    Toast.fire({
        icon: "error",
        title: "Please fill all invalid inputs!"
    })
</script>



<script type="module">
  $(function() {
        $('#birthdate').datepicker({
            changeYear: true,
            changeMonth: true,
            yearRange: "1922:c", // Start from 1922 to the current year
            dateFormat: "mm/dd/yy" // Adjust the format to match your placeholder
        })
        const inputField = document.getElementById("mobile")

        inputField.addEventListener("input", function (event) {
            // Remove any non-numeric characters
            const inputValue = event.target.value.replace(/\D/g, "")

            event.target.value = inputValue
        })
    })
</script>

@endsection