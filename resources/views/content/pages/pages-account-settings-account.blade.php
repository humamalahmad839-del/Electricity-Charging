@extends('layouts/contentNavbarLayout')

@section('title', 'Account Settings - Account')

@section('page-script')
@vite(['resources/assets/js/pages-account-settings-account.js'])
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="nav-align-top">
            <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-md-0 gap-2">
                <li class="nav-item">
                    <a class="nav-link active" href="javascript:void(0);"><i class="icon-base bx bx-user icon-sm me-1_5"></i> Account</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('pages/account-settings-notifications') }}"><i class="icon-base bx bx-bell icon-sm me-1_5"></i> Notifications</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('pages/account-settings-connections') }}"><i class="icon-base bx bx-link-alt icon-sm me-1_5"></i> Connections</a>
                </li>
            </ul>
        </div>

        <div class="card mb-6">
            <form id="formAccountSettings" method="POST" action="{{ route('account-update-profile') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="card-body">
                    <div class="d-flex align-items-start align-items-sm-center gap-6 pb-4 border-bottom">
                        <img src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('assets/img/avatars/1.png') }}" 
                             alt="user-avatar" 
                             class="d-block w-px-100 h-px-100 rounded" 
                             id="uploadedAvatar" />
                        <div class="button-wrapper">
                            <label for="upload" class="btn btn-primary me-3 mb-4" tabindex="0">
                                <span class="d-none d-sm-block">Upload new photo</span>
                                <i class="icon-base bx bx-upload d-block d-sm-none"></i>
                                <input type="file" id="upload" name="avatar" class="account-file-input" hidden accept="image/png, image/jpeg" />
                            </label>
                            <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                                <i class="icon-base bx bx-reset d-block d-sm-none"></i>
                                <span class="d-none d-sm-block">Reset</span>
                            </button>

                            <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-4">
                    <div class="row g-6">
                        <div class="col-md-6">
                            <label for="firstName" class="form-label">First Name</label>
                            <input class="form-control @error('first_name') is-invalid @enderror" 
                                   type="text" 
                                   id="firstName" 
                                   name="first_name" 
                                   value="{{ old('first_name', auth()->user()->first_name ?? '') }}" 
                                   autofocus required />
                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input class="form-control @error('last_name') is-invalid @enderror" 
                                   type="text" 
                                   name="last_name" 
                                   id="lastName" 
                                   value="{{ old('last_name', auth()->user()->last_name ?? '') }}" />
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">E-mail</label>
                            <input class="form-control" 
                                   type="text" 
                                   id="email" 
                                   name="email" 
                                   value="{{ auth()->user()->email }}" 
                                   readonly 
                                   disabled />
                            <small class="text-muted">Email address cannot be changed.</small>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="phoneNumber">Phone Number</label>
                            <input type="text" 
                                   id="phoneNumber" 
                                   name="phone" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', auth()->user()->phone ?? '') }}" 
                                   placeholder="050 123 4567" />
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="address" 
                                   name="address" 
                                   value="{{ old('address', auth()->user()->address ?? '') }}" 
                                   placeholder="Address" />
                        </div>

                        <div class="col-md-6">
                            <label for="state" class="form-label">State / Region</label>
                            <input class="form-control" 
                                   type="text" 
                                   id="state" 
                                   name="state" 
                                   value="{{ old('state', auth()->user()->state ?? '') }}" 
                                   placeholder="State" />
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" class="btn btn-primary me-3">Save changes</button>
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                    </div>
                </div>
            </form>
            </div>

        <div class="card mb-6">
            <h5 class="card-header">Change Password</h5>
            <div class="card-body">
                <form id="formChangePassword" method="POST" action="{{ route('account-update-password') }}">
                    @csrf
                    <div class="row g-6">
                        <div class="col-md-6">
                            <label for="currentPassword" class="form-label">Current Password</label>
                            <input class="form-control @error('current_password') is-invalid @enderror" 
                                   type="password" 
                                   id="currentPassword" 
                                   name="current_password" required />
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row g-6 mt-1">
                        <div class="col-md-6">
                            <label for="newPassword" class="form-label">New Password</label>
                            <input class="form-control @error('new_password') is-invalid @enderror" 
                                   type="password" 
                                   id="newPassword" 
                                   name="new_password" required />
                            @error('new_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="newPasswordConfirmation" class="form-label">Confirm New Password</label>
                            <input class="form-control" 
                                   type="password" 
                                   id="newPasswordConfirmation" 
                                   name="new_password_confirmation" required />
                        </div>
                    </div>
                    <div class="mt-6">
                        <button type="submit" class="btn btn-primary me-3">Update Password</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <h5 class="card-header">Deactivate Account</h5>
            <div class="card-body">
                <div class="mb-6 col-12 mb-0">
                    <div class="alert alert-warning">
                        <h5 class="alert-heading mb-1">Are you sure you want to deactivate your account?</h5>
                        <p class="mb-0">Once you deactivate your account, you will lose access to the system.</p>
                    </div>
                </div>
                <form id="formAccountDeactivation" method="POST" action="{{ route('auth-logout') }}">
                    @csrf
                    <div class="form-check my-4 ms-2">
                        <input class="form-check-input" type="checkbox" name="accountActivation" id="accountActivation" required />
                        <label class="form-check-label" for="accountActivation">I confirm my account deactivation</label>
                    </div>
                    <button type="submit" class="btn btn-danger deactivate-account">Deactivate Account</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection