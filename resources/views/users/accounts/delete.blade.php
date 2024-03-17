<form id="delete-user-account-form-{{$user->id}}" method="POST" action="{{ route('user_accounts.delete', $user) }}">
    @csrf
    @method('delete')
</form>