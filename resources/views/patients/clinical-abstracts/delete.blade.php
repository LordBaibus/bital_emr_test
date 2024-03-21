<form id="delete-clinical-abstract-form-{{$record->id}}" action="{{ route('clinical_abstracts.delete', $record) }}" class="d-none" method="POST">
    @csrf
    @method('delete')
</form>