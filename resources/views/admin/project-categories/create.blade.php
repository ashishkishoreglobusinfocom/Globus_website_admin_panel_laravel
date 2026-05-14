@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Project Category</h4>
    <a href="{{ route('admin.project-categories.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.project-categories.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="e.g. Government Projects">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Slug <span class="text-muted" style="font-size:12px;">(auto-generated)</span></label>
                <input type="text" id="slug" class="form-control bg-light" readonly placeholder="auto-generated">
            </div>
            <button type="submit" class="btn btn-primary w-100">Save Category</button>
        </form>
    </div>
</div>

<script>
document.querySelector('[name="name"]').addEventListener('input', function() {
    document.getElementById('slug').value = this.value
        .toLowerCase().trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-');
});
</script>
@endsection