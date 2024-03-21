<form id="delete-out-patient-form-{{$record->id}}" action="{{ route('out_patients.delete', $record->id)}}" class="d-none" method="POST">
    @csrf
    @method('delete')
</form>