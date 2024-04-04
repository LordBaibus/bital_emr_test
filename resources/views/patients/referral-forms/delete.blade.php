<form id="delete-referral-form-{{$record->id}}" method="POST" action="{{ route('referral_forms.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>