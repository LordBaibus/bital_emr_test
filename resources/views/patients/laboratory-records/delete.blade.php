<form id="delete-laboratory-record-form-{{$record->id}}" method="POST" action="{{ route('laboratory_records.delete', $record) }}">
    @csrf
    @method('delete')
</form>