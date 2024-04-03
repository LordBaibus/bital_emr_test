<form id="delete-admitting-order-form-{{$record->id}}" method="POST" action="{{ route('admitting_orders.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>