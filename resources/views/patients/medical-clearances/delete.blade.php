<form id="delete-medical-clearance-form-{{$record->id}}" method="POST" action="{{ route('medical_clearances.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>