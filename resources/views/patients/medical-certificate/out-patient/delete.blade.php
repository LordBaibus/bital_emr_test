<form id="delete-out-patient-form-{{$record->id}}" action="{{ route('medical_certificates.out_patient.delete', $record->id)}}" method="POST">
    @csrf
    @method('delete')
</form>