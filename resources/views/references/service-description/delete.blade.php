<form id="delete-service-description-form-{{$record->id}}" method="POST" action="{{ route('service_descriptions.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>