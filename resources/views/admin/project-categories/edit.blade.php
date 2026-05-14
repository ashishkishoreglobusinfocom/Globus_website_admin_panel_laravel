@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Project Category</h4>
    <a href="{{ route('admin.project-categories.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.project-categories.update', $projectCategory) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $projectCategory->name) }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Slug</label>
                <input type="text" class="form-control bg-light" value="{{ $projectCategory->slug }}" readonly>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Category</button>
        </form>
    </div>
</div>
@endsection