<form id="delete-laboratory-packages-form-{{$record->id}}" method="POST" action="{{ route('laboratory-packages.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>