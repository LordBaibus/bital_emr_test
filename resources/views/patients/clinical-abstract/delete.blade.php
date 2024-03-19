<form id="delete-clinical-abstract-form-{{$record->id}}" action="{{ route('clinical_abstract.delete', $record) }}" class="d-none" method="POST">
    @csrf
    @method('delete')
</form>