@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">{{ $user->name }} — Permissions</h4>
    <a href="{{ route('admin.permissions.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

<form method="POST" action="{{ route('admin.permissions.update', $user) }}">
    @csrf
    @method('PUT')

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Assign Role</div>
        <div class="card-body">
            <div class="d-flex gap-3">
                @foreach($roles as $role)
                <div class="form-check">
                    <input class="form-check-input" type="radio"
                           name="role" value="{{ $role->name }}"
                           id="role_{{ $role->name }}"
                           {{ $userRole === $role->name ? 'checked' : '' }}>
                    <label class="form-check-label" for="role_{{ $role->name }}">
                        {{ ucfirst($role->name) }}
                    </label>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-semibold">Direct Permissions</div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($allPermissions as $module => $perms)
                <div class="col-md-4">
                    <div class="border rounded p-3">
                        <div class="fw-semibold text-capitalize mb-2" style="font-size:13px;">{{ $module }}</div>
                        @foreach($perms as $perm)
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox"
                                   name="permissions[]"
                                   value="{{ $perm->name }}"
                                   id="perm_{{ $perm->name }}"
                                   {{ in_array($perm->name, $userPermissions) ? 'checked' : '' }}>
                            <label class="form-check-label" style="font-size:13px;" for="perm_{{ $perm->name }}">
                                {{ $perm->name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary px-4">Save Permissions</button>
</form>
@endsection