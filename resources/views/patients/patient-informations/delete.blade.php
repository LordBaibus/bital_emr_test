<form id="delete-patient-form-{{$patient->id}}" action="{{ route('patients.delete', $patient)}}" class="d-none" method="POST">
    @csrf
    @method('delete')
</form>