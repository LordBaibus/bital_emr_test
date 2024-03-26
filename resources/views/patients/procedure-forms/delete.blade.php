<form id="delete-procedure-form-{{$record->id}}" method="POST" action="{{ route('procedure_forms.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>