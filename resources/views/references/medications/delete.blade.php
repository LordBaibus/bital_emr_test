<form id="delete-medications-form-{{$record->id}}" method="POST" action="{{ route('medications.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>