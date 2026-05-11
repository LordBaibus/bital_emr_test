<form id="delete-visiting-record-form-{{$record->id}}" method="POST" action="{{ route('visiting_records.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>