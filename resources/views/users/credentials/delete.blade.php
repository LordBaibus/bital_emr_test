<form id="delete-user-group-form-{{$role->id}}" method="POST" action="{{ route('user_credentials.delete', $role) }}">
    @csrf
    @method('delete')
</form>