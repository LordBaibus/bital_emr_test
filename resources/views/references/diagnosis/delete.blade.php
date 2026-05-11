<form id="delete-diagnosis-form-{{$record->id}}" method="POST" action="{{ route('diagnosis.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>