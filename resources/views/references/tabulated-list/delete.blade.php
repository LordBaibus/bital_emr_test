<form id="delete-tabulated-list-form-{{$record->id}}" method="POST" action="{{ route('tabulated-list.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>