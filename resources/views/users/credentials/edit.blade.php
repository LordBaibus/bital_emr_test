<div class="modal fade" id="edit-user-group-{{$role->id}}" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit User Group</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-user-group-form-{{$role->id}}" method="POST" action="{{ route('user_credentials.update', $role) }}" autocomplete="on">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-1">
                        <label for="name" class="col-sm-3 col-form-label">User Credential Name</label>
                        <div class="col-sm-9 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-name-{{ $role->id }}" name="name" class="form-control @if($errors->has('update')) @error('name') is-invalid @enderror @endif" placeholder="User group name" value="{{ $errors->has('update') ? old('name') : $role->name }}">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label for="description" class="col-sm-3 col-form-label">Description</label>
                        <div class="col-sm-9 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-paper-plane"></i></span>
                            </div>
                            <textarea type="text" id="edit-description-{{ $role->id }}" name="description" class="form-control @if($errors->has('update')) @error('description') is-invalid @enderror @endif" placeholder="Description">{{ $errors->has('update') ? old('description') : $role->description }}</textarea>
                        </div>
                    </div>
                    <div class="card card-outline card-alphamed mb-0">
                        <div class="card-header text-center py-2">
                            <h6 class="m-0 font-weight-bold">User Permissions</h6>
                        </div>

                        @foreach (glob(base_path() . '/resources/views/users/credentials/edit-cards/*.blade.php') as $file)
                            @include('users.credentials.edit-cards.' . basename(str_replace('.blade.php', '', $file)))
                        @endforeach
                    </div>
                    <input type="hidden" id="edit-permissions-{{ $role->id }}" name="permission" value="">
                </form>
            </div>
            <div class="modal-footer p-2">
                <button type="button" onclick="updateRecord({{ $role->id }})" form="new-user-group-form" class="btn btn-success btn-sm">
                    <i class="fas fa-check mr-1"></i>
                    {{ __('Save') }}
                </button>
                <button type="button" data-dismiss="modal" class="btn btn-danger btn-sm">
                    <i class="fas fa-times mr-1"></i>
                    {{ __('Cancel') }}
                </button>
            </div>
        </div>
    </div>
</div>
