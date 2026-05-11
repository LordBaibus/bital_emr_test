<form id="delete-remarksmedication-form-{{$record->id}}" method="POST" action="{{ route('remarksmedication.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>