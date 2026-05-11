<form id="delete-remarks-form-{{$record->id}}" method="POST" action="{{ route('remarks.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>