<div class="modal fade" id="edit-user-account-{{$user->id}}" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">Edit User Account</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="edit-user-account-form-{{$user->id}}" class="text-left" method="POST" action="{{ route('user_accounts.update', $user)}}" enctype="multipart/form-data" autocomplete="on">
                    @csrf
                    @method('PUT')
                    <div class="form-group row mb-1">
                        <label for="edit-username-{{$user->id}}" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-username-{{$user->id}}" name="username" class="form-control @if($errors->has('update')) @error('username') is-invalid @enderror @endif" placeholder="Username" value="{{ $errors->has('update') ? old('username') : $user->username }}">
                            @if($errors->has('update'))
                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-role-{{$user->id}}" class="col-sm-4 col-form-label">Type of User</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <select id="edit-role-{{$user->id}}" name="role_id" class="form-control @if($errors->has('update')) @error('role_id') is-invalid @enderror @endif">
                                <option disabled selected>Select</option>
                                @foreach($roles as $role)
                                    <option @selected($errors->has('update') ? old('role_id') : $user->role->id) value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('update'))
                                @error('role_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-password-{{$user->id}}" class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" id="edit-password-{{$user->id}}" name="password" class="form-control @if($errors->has('update')) @error('password') is-invalid @enderror @endif" placeholder="Password">
                            @if($errors->has('update'))
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-password-confirm-{{$user->id}}" class="col-sm-4 col-form-label">Confirm Password</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" id="edit-password-confirm-{{$user->id}}" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                            
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-first-name-{{$user->id}}" class="col-sm-4 col-form-label">First Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-first-name-{{$user->id}}" name="first_name" class="form-control @if($errors->has('update')) @error('first_name') is-invalid @enderror @endif" placeholder="First Name" value="{{ $errors->has('update') ? old('first_name') : ($user->userDetail()->exists() ? $user->userDetail->first_name : '') }}">
                            @if($errors->has('update'))
                                @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-middle-name-{{$user->id}}" class="col-sm-4 col-form-label">Middle Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-middle-name-{{$user->id}}" name="middle_name" class="form-control @if($errors->has('update')) @error('middle_name') is-invalid @enderror @endif" placeholder="Middle Name" value="{{ $errors->has('update') ? old('middle_name') : ($user->userDetail()->exists() ? $user->userDetail->middle_name : '') }}">
                            @if($errors->has('update'))
                                @error('middle_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-last-name-{{$user->id}}" class="col-sm-4 col-form-label">Last Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="edit-last-name-{{$user->id}}" name="last_name" class="form-control @if($errors->has('update')) @error('last_name') is-invalid @enderror @endif" placeholder="Last Name" value="{{ $errors->has('update') ? old('last_name') : ($user->userDetail()->exists() ? $user->userDetail->last_name : '') }}">
                            @if($errors->has('update'))
                                @error('last_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-address-{{$user->id}}" class="col-sm-4 col-form-label">Address</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                            </div>
                            <textarea type="text" id="edit-address-{{$user->id}}" name="address" class="form-control @if($errors->has('update')) @error('address') is-invalid @enderror @endif" placeholder="Address" value="{{ $errors->has('update') ? old('address') : ($user->userDetail()->exists() ? $user->userDetail->address : '') }}"></textarea>
                            @if($errors->has('update'))
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-email-{{$user->id}}" class="col-sm-4 col-form-label">Email Address</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="text" id="edit-email-{{$user->id}}" name="email" class="form-control @if($errors->has('update')) @error('email') is-invalid @enderror @endif" placeholder="Email Address" value="{{ $errors->has('update') ? old('email') : $user->email }}">
                            @if($errors->has('update'))
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-telephone-{{$user->id}}" class="col-sm-4 col-form-label">Telephone</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="edit-telephone-{{$user->id}}" name="telephone" class="form-control @if($errors->has('update')) @error('telephone') is-invalid @enderror @endif" placeholder="Telephone" value="{{ $errors->has('update') ? old('telephone') : ($user->userDetail()->exists() ? $user->userDetail->telephone : '') }}">
                            @if($errors->has('update'))
                                @error('telephone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="edit-mobile-{{$user->id}}" class="col-sm-4 col-form-label">Mobile</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-mobile"></i></span>
                            </div>
                            <input type="text" id="edit-mobile-{{$user->id}}" name="mobile" class="form-control @if($errors->has('update')) @error('mobile') is-invalid @enderror @endif" placeholder="Mobile" value="{{ $errors->has('update') ? old('mobile') : ($user->userDetail()->exists() ? $user->userDetail->mobile : '') }}">
                            @if($errors->has('update'))
                                @error('mobile')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>

                    {{-- <div class="col g-2 justify-content-center align-items-center mb-1">
                        <div class="row">
                            <div style="outline: 1px solid black; height: 180px; width: 180px; margin: auto; margin-top: 10px;">
                                <p style="text-align: center; font-weight: bold; margin: 0; border-bottom: 1px solid black;">User Photo</p>
                                <div class="image-container d-flex justify-content-center align-items-center m-auto" style="height: 150px; width: 150px;">
                                    <i id="edit-user-img-icon-{{$user->id}}" class="far fa-image fa-3x {{($user->userDetail()->exists() ? ($user->userDetail->avatar !== null ? 'd-none' : '') : '')}}"></i>
                                    <img src="{{ ($user->userDetail()->exists() ? $user->userDetail->avatar : '')}}" id="edit-avatar-preview-{{$user->id}}" width="150" height="150" style="{{ ($user->userDetail()->exists() ? ($user->userDetail->avatar !== null ? 'display: block;' : 'display:none;') : 'display:none;')}}">
                                </div>
                            </div>
                            @if($errors->has('update'))
                                @error('avatar')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                        <div class="row">
                            <div style="width: 180px; margin: auto;">
                                <input id="edit-avatar-{{$user->id}}" name="avatar" type="file" onchange="userUser({{$user->id}})" class="@if($errors->has('update')) @error('avatar') is-invalid @enderror @endif" style="opacity: 0; position: absolute; height: 0; width: 0;" accept="image/*" >
                                <button type="button" onclick="uploadEditImage({{$user->id}})" class="btn btn-sm btn-light w-100" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                    Browse Photo...
                                </button>
                            </div>
                        </div>
                    </div> --}}

                </form>
            </div>

            <div class="modal-footer p-2">
                <button type="button" onclick="editUser({{$user->id}})" class="btn btn-success btn-sm">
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