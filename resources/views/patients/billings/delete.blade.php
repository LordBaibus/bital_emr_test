<form id="delete-billing-form-{{$record->id}}" action="{{ route('billings.delete', $record) }}" method="POST" class="d-none">
    @csrf
    @method('delete')
</form>