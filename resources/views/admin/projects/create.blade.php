@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Project</h4>
    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Project Category <span class="text-danger">*</span></label>
                <select name="project_category_id" class="form-select @error('project_category_id') is-invalid @enderror">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('project_category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('project_category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Project Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Enter project name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">PDF File <span class="text-danger">*</span></label>
                <input type="file" name="pdf" class="form-control @error('pdf') is-invalid @enderror"
                       accept=".pdf" id="pdfInput">
                <small class="text-muted">Only PDF — Max 10MB</small>
                @error('pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div id="pdfName" class="text-success mt-1" style="font-size:13px;display:none;"></div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Project</button>
        </form>
    </div>
</div>

<script>
document.getElementById('pdfInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        document.getElementById('pdfName').style.display = 'block';
        document.getElementById('pdfName').textContent = '✓ ' + file.name;
    }
});
</script>
@endsection