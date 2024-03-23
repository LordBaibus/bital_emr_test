<form id="delete-prescription-form-{{$record->id}}" method="POST" action="{{ route('prescriptions.delete', $record) }}">
    @csrf
    @method('delete')
</form>