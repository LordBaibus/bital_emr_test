<form id="delete-operative-technique-form-{{$record->id}}" action="{{ route('operative_techniques.delete', $record) }}" method="POST" class="d-none">
    @csrf
    @method('delete')
</form>