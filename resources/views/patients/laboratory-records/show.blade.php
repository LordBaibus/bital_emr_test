@extends('layouts.main')

@section('content')
<div class="content-header p-2">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="m-0 p-0 font-weight-bold"><i class="fas fa-microscope px-2"></i>{{ __('Laboratory Records') }}</h3>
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
                    <li class="breadcrumb-item {{ str_contains(Request::path(), 'laboratory-records/view') ? 'active' : ''}}">
                        {{ __('Laboratory Records') }}
                    </li>
                </ol>
            </div>
        </div>
    </div>
</div>


<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-outline card-alphamed">
                    <div class="card-header py-2">
                        <button class="btn btn-sm btn-dark" 
                            @can('create', \App\Models\Patients\LaboratoryRecord::class) data-toggle="modal" data-target="#new-laboratory-record-modal" @else onclick="noAccess()" @endcan>
                            <i class="fas fa-plus-circle mx-1"></i>
                            {{ __('Add New Record') }}
                        </button>
                        @can('create', \App\Models\Patients\LaboratoryRecord::class)
                            @include('patients.laboratory-records.create')
                        @endcan
                        <a href="{{ session()->has('patient') ? route('patients.index') : route('laboratory_records.index') }}" class="btn btn-light rounded-circle py-1 float-right">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    <div class="card-body ">
                        <div class="row mb-4">
                            <div class="col-sm-12">
                                <span class="bg-alphamed text-white p-1 font-weight-bold" style="letter-spacing: 1px;">
                                    <span class="bg-dark p-1 text-uppercase">Patient:</span>
                                    {{ $patient->first_name . ' ' . $patient->middle_name . ' ' . $patient->last_name}}
                                    <span class="bg-dark p-1 text-uppercase">Age:</span>
                                    @if($patient->birthdate->age < 1)
                                        @if($patient->birthdate->diffInMonths() < 1)
                                            @if ($patient->birthdate->diffInDays() < 2)
                                                {{ number_format($patient->birthdate->diffInDays(), 0, '', '') . ' day old' }}
                                            @else
                                                {{ number_format($patient->birthdate->diffInDays(), 0, '', '') . ' days old' }}
                                            @endif
                                        @else
                                            @if ($patient->birthdate->diffInMonths() < 2)
                                                {{ number_format($patient->birthdate->diffInMonths(), 0, '', '') . ' month old' }}
                                            @else
                                                {{ number_format($patient->birthdate->diffInMonths(), 0, '', '') . ' months old' }}
                                            @endif
                                        @endif
                                    @else
                                        @if($patient->birthdate->age < 2)
                                            {{ $patient->birthdate->age . ' year old'}}
                                        @else
                                            {{ $patient->birthdate->age . ' years old'}}
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </div>
                        <table id="recordList" class="table table-sm table-responsive-md table-responsive-sm table-striped table-bordered nowrap">
                            <thead class="table-dark">
                                <tr>
                                    <th>Document Code</th>
                                    <th>Date</th>
                                    <th>Details</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($laboratoryRecords as $record)
                                    <tr>
                                        <td>
                                            <i class="fas fa-print mx-2"></i>
                                            {{ $record->document_number }}
                                        </td>
                                        <td>{{ $record->entry_date->format('m/d/Y') }}</td>
                                        <td>{{ $record->result }}</td>
                                        <td class="text-center">
                                            <button data-toggle="tooltip" data-placement="bottom" data-title="View Record" type="button" class="btn btn-primary btn-sm" 
                                            onclick="@can('view', $record) viewClinicalAbstractModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            @can('view', $record) @include('patients.laboratory-records.view') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Edit Record" type="button" class="btn btn-success btn-sm" 
                                            onclick="@can('update', $record) editLaboratoryRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            @can('update', $record) @include('patients.laboratory-records.edit') @endcan

                                            <button data-toggle="tooltip" data-placement="bottom" data-title="Delete Record" type="button" class="btn btn-danger btn-sm" 
                                            onclick="@can('delete', $record) deleteLaboratoryRecordModal({{$record->id}}) @else noAccess() @endcan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                            @can('delete', $record) @include('patients.laboratory-records.delete') @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
@if($errors->has('store'))
<script type="module">
    $(function() {
        $('#new-laboratory-record-modal').modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@elseif($errors->has('update'))
<script type="module">
    $(function() {
        const modalId = {{ $errors->first('update') }}
        $(`#edit-laboratory-record-modal-${modalId}`).modal('show')

        Toast.fire({
            icon: "error",
            title: "Update all invalid inputs!"
        })
    })
</script>
@endif
<script type="module">
    $(function() {
        $('#recordList').DataTable({
            autoWidth: false,
            responsive: true,
            order: [],
            columnDefs: [{ orderable: false, targets: 3,}]
        })

        $('#entry-date').datepicker()
    })
</script>
<script>

    function sendNewLaboratoryRecord() {
        const newLaboratoryRecordForm = $('#new-laboratory-record-form')

        newLaboratoryRecordForm.validate({
            errorPlacement: $.noop
        })
        
        if(newLaboratoryRecordForm.valid()) {
            newLaboratoryRecordForm.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function sendUpdateLaboratoryRecord(recordId) {
        const updateLaboratoryRecordModal = $(`#edit-laboratory-record-form-${recordId}`)

        updateLaboratoryRecordModal.validate({
            errorPlacement: $.noop
        })

        if(updateLaboratoryRecordModal.valid()) {
            updateLaboratoryRecordModal.submit()
        } else {
            Toast.fire({
                icon: "error",
                title: "Please fill the necessary information!"
            })
        }
    }

    function viewClinicalAbstractModal(recordId) {
        $(`#view-clinical-abstract-modal-${recordId}`).modal('show')
    }

    function editLaboratoryRecordModal(recordId) {
        $(`#edit-laboratory-record-modal-${recordId}`).modal('show')

        $(`#edit-laboratory-record-modal-${recordId}`).on('shown.bs.modal', function() {
            document.querySelector(`#result-${recordId}`).focus()
            document.querySelector(`#edit-laboratory-record-modal-${recordId}`).addEventListener('paste', (event) => {
                document.querySelector(`#laboratory_image_${recordId}`).files = event.clipboardData.files
                document.querySelector(`#laboratory_image_${recordId}`).dispatchEvent(new Event('change'))
            })
        })
        
        document.querySelector(`#laboratory_image_${recordId}`).onchange = evnt => {
            const [file] = document.querySelector(`#laboratory_image_${recordId}`).files 
            if (file) {
                document.querySelector(`#img-preview-${recordId}`).src = URL.createObjectURL(file)
            }
        }
    }

    function deleteLaboratoryRecordModal(recordId) {
        Swal.fire({
            title: 'Delete Record?',
            icon: 'warning',
            text: 'Are you sure you want to delete this laboratory record?',
            allowOutsideClick: false,
            showConfirmButton: true,
            confirmButtonText: 'Delete',
            confirmButtonColor: '#dc3545',
            showCancelButton: true,
            focusCancel: true,
        }).then(result => {
            if(result.isConfirmed) {
                $(`#delete-laboratory-record-form-${recordId}`).submit()
            }
        })
        
    }
</script>


<script>
    let video = document.querySelector('#video')
    let canvas = document.querySelector('#canvas')
    //let photo = document.querySelector('#img-preview')
    let startbutton = document.querySelector('#startbutton')
    let image = document.querySelector('#laboratory_image')

    let width = 900;
    let height = 0;

    let streaming = false;

    function showModal() {
        $('#capture-image-modal').modal('show')

        navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false
        }).then(function(stream) {
            video.srcObject = stream
            video.play()
        }).catch(function(err){
            console.log('An error occured: ' + `${err}`)
        })

        video.addEventListener('canplay', (event) => {
            if (!streaming) {
                height = video.videoHeight / (video.videoWidth / width)

                if (isNaN(height)) {
                    height = width / (4 / 3)
                }

                video.setAttribute("width", width)
                video.setAttribute("height", height)
                canvas.setAttribute("width", width)
                canvas.setAttribute("height", height)
                streaming = true;
            }
        }, false )

        startbutton.addEventListener('click', (event) => {
            takepicture()
            event.preventDefault()
            closeModal()
        }, false)

        function takepicture() {
            let context = canvas.getContext('2d');
            canvas.width = width;
            canvas.height = height;
            context.drawImage(video, 0, 0, width, height);

            canvas.toBlob((blob) => {
                let data = URL.createObjectURL(blob)
                //photo.src = data
                const dT = new ClipboardEvent('').clipboardData || // Firefox < 62 workaround exploiting https://bugzilla.mozilla.org/show_bug.cgi?id=1422655
                new DataTransfer(); // specs compliant (as of March 2018 only Chrome)
                dT.items.add(new File([blob], 'newLabImage.png', {type: 'image/png'}));
                image.files = dT.files
                image.dispatchEvent(new Event('change'))
            })
            //document.querySelector('#img-icon').style.display = 'none'
            //photo.style.display = 'block'
        }
    }

    function closeModal() {
        $('#capture-image-modal').modal('hide')
    }

    $('#capture-image-modal').on('hidden.bs.modal', function() {
        video.srcObject.getTracks().forEach((track) => {
            track.stop()
            streaming = false
        })
    })

</script>


<script>
    const imgInput = document.querySelector('#laboratory_image');
    const imgCont = document.querySelector('#img-preview');
    const icons = document.querySelector('#img-icon');

    imgInput.onchange = evnt => {
        const [file] = imgInput.files 
        if (file) {
            imgCont.src = URL.createObjectURL(file)
            imgCont.style.display = 'block'
            icons.style.display = 'none'
        }
    }

    $('#new-laboratory-record-modal').on('shown.bs.modal', function() {
        document.querySelector('#result').focus()
        document.querySelector('#new-laboratory-record-modal').addEventListener('paste', (event) => {
            imgInput.files = event.clipboardData.files
            imgInput.dispatchEvent(new Event('change'))
        })
    })

    // window.addEventListener('paste', (event) => {
    //     imgInput.files = event.clipboardData.files
    //     imgInput.dispatchEvent(new Event('change'))
    // })
</script>

<script>
    function showUpdateModal(recordId) {
        $(`#capture-image-modal-${recordId}`).modal('show')

        let video = document.querySelector(`#video-${recordId}`)
        let canvas = document.querySelector(`#canvas-${recordId}`)
        let startbutton = document.querySelector(`#startbutton-${recordId}`)
        let image = document.querySelector(`#laboratory_image_${recordId}`)

        let width = 900;
        let height = 0;

        let streaming = false;

        navigator.mediaDevices.getUserMedia({
            video: true,
            audio: false
        }).then(function(stream) {
            video.srcObject = stream
            video.play()
        }).catch(function(err){
            console.log('An error occured: ' + `${err}`)
        })

        video.addEventListener('canplay', (event) => {
            if (!streaming) {
                height = video.videoHeight / (video.videoWidth / width)

                if (isNaN(height)) {
                    height = width / (4 / 3)
                }

                video.setAttribute("width", width)
                video.setAttribute("height", height)
                canvas.setAttribute("width", width)
                canvas.setAttribute("height", height)
                streaming = true;
            }
        }, false )

        startbutton.addEventListener('click', (event) => {
            takeEditedPicture()
            event.preventDefault()
            closeEditModal(recordId)
        }, false)

        function takeEditedPicture() {
            let context = canvas.getContext('2d');
            canvas.width = width;
            canvas.height = height;
            context.drawImage(video, 0, 0, width, height);

            canvas.toBlob((blob) => {
                let data = URL.createObjectURL(blob)
                const dT = new ClipboardEvent('').clipboardData || // Firefox < 62 workaround exploiting https://bugzilla.mozilla.org/show_bug.cgi?id=1422655
                new DataTransfer(); // specs compliant (as of March 2018 only Chrome)
                dT.items.add(new File([blob], 'edit-lab-image.png', {type: 'image/png'}));
                image.files = dT.files
                image.dispatchEvent(new Event('change'))
            })
        }
    }

    function closeEditModal(recordId) {
        $(`#capture-image-modal-${recordId}`).modal('hide')
        document.querySelector(`#video-${recordId}`).srcObject.getTracks().forEach((track) => {
            track.stop()
        })
    }

</script>


@endsection
