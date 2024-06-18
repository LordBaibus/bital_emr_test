<div class="modal fade" id="new-user-account" data-backdrop="static" keyboard="false" tab-index="-1">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-alphamed p-2 text-white align-items-center">
                <h5 class="modal-title">New User Account</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="mr-1">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="new-user-account-form" class="text-left" method="POST" action="{{ route('user_accounts.save')}}" enctype="multipart/form-data" autocomplete="on">
                    @csrf
                    <div class="form-group row mb-1">
                        <label for="username" class="col-sm-4 col-form-label">Username</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="username" name="username" class="form-control @if($errors->has('store')) @error('username') is-invalid @enderror @endif" placeholder="Username" value="{{ $errors->has('store') ? old('username') : '' }}">
                            @if($errors->has('store'))
                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="role" class="col-sm-4 col-form-label">User Credential</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <select id="role" name="role_id" class="form-control @if($errors->has('store')) @error('role_id') is-invalid @enderror @endif">
                                <option disabled selected>Select</option>
                                @foreach($roles as $role)
                                    <option @selected($errors->has('store') ? old('role_id') : '') value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('store'))
                                @error('role_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="password" class="col-sm-4 col-form-label">Password</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" id="password" name="password" class="form-control @if($errors->has('store')) @error('password') is-invalid @enderror @endif" placeholder="Password">
                            @if($errors->has('store'))
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="password-confirm" class="col-sm-4 col-form-label">Confirm Password</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                            </div>
                            <input type="password" id="password-confirm" name="password_confirmation" class="form-control" placeholder="Confirm Password">
                            
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="first-name" class="col-sm-4 col-form-label">First Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="first-name" name="first_name" class="form-control @if($errors->has('store')) @error('first_name') is-invalid @enderror @endif" placeholder="First Name" value="{{ $errors->has('store') ? old('first_name') : '' }}">
                            @if($errors->has('store'))
                                @error('first_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="middle-name" class="col-sm-4 col-form-label">Middle Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="middle-name" name="middle_name" class="form-control @if($errors->has('store')) @error('middle_name') is-invalid @enderror @endif" placeholder="Middle Name" value="{{ $errors->has('store') ? old('middle_name') : '' }}">
                            @if($errors->has('store'))
                                @error('middle_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="last-name" class="col-sm-4 col-form-label">Last Name</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                            </div>
                            <input type="text" id="last-name" name="last_name" class="form-control @if($errors->has('store')) @error('last_name') is-invalid @enderror @endif" placeholder="Last Name" value="{{ $errors->has('store') ? old('last_name') : '' }}">
                            @if($errors->has('store'))
                                @error('last_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="address" class="col-sm-4 col-form-label">Address</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-home"></i></span>
                            </div>
                            <textarea type="text" id="address" name="address" class="form-control @if($errors->has('store')) @error('address') is-invalid @enderror @endif" placeholder="Address" value="{{ $errors->has('store') ? old('address') : '' }}"></textarea>
                            @if($errors->has('store'))
                                @error('address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="email" class="col-sm-4 col-form-label">Email Address</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                            <input type="text" id="email" name="email" class="form-control @if($errors->has('store')) @error('email') is-invalid @enderror @endif" placeholder="Email Address" value="{{ $errors->has('store') ? old('email') : '' }}">
                            @if($errors->has('store'))
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="telephone" class="col-sm-4 col-form-label">Telephone</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" id="telephone" name="telephone" class="form-control @if($errors->has('store')) @error('telephone') is-invalid @enderror @endif" placeholder="Telephone" value="{{ $errors->has('store') ? old('telephone') : '' }}">
                            @if($errors->has('store'))
                                @error('telephone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                    </div>
                    <div class="form-group row mb-1">
                        <label for="mobile" class="col-sm-4 col-form-label">Mobile</label>
                        <div class="col-sm-8 input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-mobile"></i></span>
                            </div>
                            <input type="text" id="mobile" name="mobile" class="form-control @if($errors->has('store')) @error('mobile') is-invalid @enderror @endif" placeholder="Mobile" value="{{ $errors->has('store') ? old('mobile') : '' }}">
                            @if($errors->has('store'))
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
                                    <i id="user-img-icon" class="far fa-image fa-3x"></i>
                                    <img src="" id="avatar-preview" width="150" height="150" style="display: none;">
                                </div>
                            </div>
                            @if($errors->has('store'))
                                @error('avatar')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            @endif
                        </div>
                        <div class="row">
                            <div style="width: 180px; margin: auto;">
                                <input id="avatar" name="avatar" type="file" class="@if($errors->has('store')) @error('avatar') is-invalid @enderror @endif" style="opacity: 0; position: absolute; height: 0; width: 0;" accept="image/*" >
                                <button type="button" onclick="document.querySelector('#avatar').click()" class="btn btn-sm btn-light w-100" style="border: 1px solid gray; border-radius: 0; margin-top: 5px;">
                                    Browse Photo...
                                </button>
                            </div>
                        </div>
                    </div> --}}

                </form>
            </div>

            <div class="modal-footer p-2">
                <button type="button" onclick="saveNewUser()" form="new-user-group-form" class="btn btn-success btn-sm">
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