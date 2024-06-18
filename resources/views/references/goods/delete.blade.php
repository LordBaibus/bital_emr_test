<form id="delete-goods-form-{{$record->id}}" method="POST" action="{{ route('goods.delete', $record) }}" class="d-none">
    @csrf
    @method('delete')
</form>