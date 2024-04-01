<form id="delete-laboratory-request-form-{{$record->id}}" method="POST" action="{{ route('laboratory_requests.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>