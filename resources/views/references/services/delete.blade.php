<form id="delete-service-form-{{$record->id}}" method="POST" action="{{ route('services.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>