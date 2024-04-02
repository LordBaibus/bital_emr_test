<form id="delete-in-patient-form-{{$record->id}}" method="POST" action="{{ route('in_patients.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>