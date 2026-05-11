<form id="delete-tabulated-record-form-{{$record->id}}" method="POST" action="{{ route('tabulated_record.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>