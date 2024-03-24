<form id="delete-appointment-form-{{$record->id}}" method="POST" action="{{ route('appointments.delete', $record) }}">
    @csrf
    @method('delete')
</form>