@extends('layouts/contentNavbarLayout')

@section('title', 'Roles & Permissions Management')

@section('content')
<div class="row">
    <div class="col-12">
        
        <!-- Alerts Section -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bx bx-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bx bx-error-circle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <div class="fw-bold mb-1"><i class="bx bx-x-circle me-1"></i> Please fix the following errors:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Header & Add Role Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold py-1 mb-0"><span class="text-muted fw-light">Admin /</span> Roles & Permissions</h4>
            
            @can('roles.create')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                    <i class="bx bx-plus me-1"></i> Add New Role
                </button>
            @endcan
        </div>

        <!-- Roles Table Card -->
        <div class="card mb-6">
            <h5 class="card-header">Existing Roles</h5>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Role Name</th>
                            <th>Guard</th>
                            <th>Assigned Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @forelse ($roles as $role)
                            @php
                                $isDefaultRole = in_array($role->name, ['super-admin', 'support-staff', 'station-manager', 'ev-user']);
                            @endphp
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">{{ $role->name }}</span>
                                    @if($isDefaultRole)
                                        <span class="badge bg-label-secondary ms-1">System</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-label-info">{{ $role->guard_name }}</span></td>
                                <td>
                                    @forelse ($role->permissions as $perm)
                                        <span class="badge bg-label-primary me-1 mb-1">{{ $perm->name }}</span>
                                    @empty
                                        <span class="text-muted fs-7">No permissions assigned</span>
                                    @endforelse
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        {{-- Edit Button --}}
                                        @can('roles.edit')
                                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editRoleModal{{ $role->id }}">
                                                <i class="bx bx-edit-alt me-1"></i> Edit
                                            </button>
                                        @endcan

                                        {{-- Delete Button (Hidden for System Default Roles) --}}
                                        @can('roles.delete')
                                            @if (!$isDefaultRole)
                                                <form action="{{ route('roles.destroy', $role->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete the role &quot;{{ $role->name }}&quot;?');" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bx bx-trash me-1"></i> Delete
                                                    </button>
                                                </form>
                                            @endif
                                        @endcan
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Role Modal -->
                            <div class="modal fade" id="editRoleModal{{ $role->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('admin.roles.update', $role->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Role: {{ $role->name }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-4">
                                                    <label class="form-label" for="roleName{{ $role->id }}">Role Name</label>
                                                    <input type="text" class="form-control" id="roleName{{ $role->id }}" name="name" value="{{ $role->name }}" {{ $isDefaultRole ? 'readonly' : '' }} required>
                                                    @if($isDefaultRole)
                                                        <small class="text-muted">System default role names cannot be renamed.</small>
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label d-block">Select Permissions</label>
                                                    <div class="row g-2" style="max-height: 250px; overflow-y: auto;">
                                                        @foreach ($permissions as $permission)
                                                            <div class="col-md-6">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_edit_{{ $role->id }}_{{ $permission->id }}" {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="perm_edit_{{ $role->id }}_{{ $permission->id }}">
                                                                        {{ $permission->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No roles defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Assign Role to User Card -->
        @can('roles.assign')
            <div class="card">
                <h5 class="card-header">Assign Role to Employee / User</h5>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.assign-role') }}">
                        @csrf
                        <div class="row g-4 align-items-end">
                            <div class="col-md-5">
                                <label class="form-label" for="user_id">Select User</label>
                                <select class="form-select" id="user_id" name="user_id" required>
                                    <option value="">Choose User...</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->first_name ?? $user->email }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label" for="role">Select Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">Choose Role...</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bx bx-check me-1"></i> Assign
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endcan

    </div>
</div>

<!-- Modal: Create New Role -->
@can('roles.create')
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.roles.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Create New Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label" for="newRoleName">Role Name</label>
                            <input type="text" class="form-control" id="newRoleName" name="name" placeholder="e.g. station-manager" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label d-block">Assign Permissions</label>
                            <div class="row g-2" style="max-height: 250px; overflow-y: auto;">
                                @foreach ($permissions as $permission)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->name }}" id="perm_create_{{ $permission->id }}">
                                            <label class="form-check-label" for="perm_create_{{ $permission->id }}">
                                                {{ $permission->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endcan
@endsection