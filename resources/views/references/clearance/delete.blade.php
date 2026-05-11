<form id="delete-clearance-form-{{$record->id}}" method="POST" action="{{ route('clearance.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>