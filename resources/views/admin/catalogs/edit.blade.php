@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Catalog</h4>
    <a href="{{ route('admin.catalogs.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.catalogs.update', $catalog) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $catalog->name) }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Alt Name</label>
                    <input type="text" name="alt_name" class="form-control"
                           value="{{ old('alt_name', $catalog->alt_name) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Title</label>
                    <input type="text" name="title" class="form-control"
                           value="{{ old('title', $catalog->title) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $catalog->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $catalog->description) }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">PDF File</label>
                    <input type="file" name="pdf" class="form-control @error('pdf') is-invalid @enderror"
                           accept=".pdf" id="pdfInput">
                    <small class="text-muted">Only PDF — Max 5MB. Leave empty to keep current.</small>
                    @error('pdf') <div class="invalid-feedback">{{ $message }}</div> @enderror

                    @if($catalog->pdf)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $catalog->pdf) }}" target="_blank"
                           class="btn btn-sm btn-outline-secondary">View Current PDF</a>
                    </div>
                    @endif

                    <div id="pdfName" class="text-success mt-1" style="font-size:13px;display:none;"></div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-4">Update Catalog</button>
                </div>
            </div>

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