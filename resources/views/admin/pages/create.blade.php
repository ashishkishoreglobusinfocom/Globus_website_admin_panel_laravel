@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Page</h4>
    <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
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

<form method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-lg-8">

            {{-- Page Content --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Page Content</div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Heading <span class="text-danger">*</span></label>
                        <input type="text" name="page_heading" id="page_heading"
                               class="form-control @error('page_heading') is-invalid @enderror"
                               value="{{ old('page_heading') }}" placeholder="Enter page heading">
                        @error('page_heading')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug <span class="text-muted" style="font-size:12px;">(auto-generated)</span></label>
                        <input type="text" id="slug_preview" class="form-control bg-light" readonly placeholder="slug will appear here">
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Page Content</label>
                        <textarea name="page_content" id="page_content" class="form-control" rows="12">{{ old('page_content') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Meta Information --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Meta Information</div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Title</label>
                        <input type="text" name="meta_title"
                               class="form-control @error('meta_title') is-invalid @enderror"
                               value="{{ old('meta_title') }}" placeholder="SEO title (recommended: 60 chars)">
                        @error('meta_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"
                                  placeholder="SEO description (recommended: 160 chars)">{{ old('meta_description') }}</textarea>
                    </div>

                    <div class="mb-0">
                        <label class="form-label fw-semibold">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control"
                               value="{{ old('meta_keywords') }}" placeholder="keyword1, keyword2, keyword3">
                        <small class="text-muted">Comma separated keywords</small>
                    </div>

                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            {{-- Publish --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Publish</div>
                <div class="card-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Save Page</button>

                </div>
            </div>

            {{-- Banner Image --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Banner Image</div>
                <div class="card-body">
                    <input type="file" name="banner" class="form-control" accept="image/*" id="bannerInput">
                    <small class="text-muted d-block mt-1">JPG, PNG, SVG — Max 2MB</small>
                    <div id="bannerPreview" class="mt-3" style="display:none;">
                        <img id="previewImg" src="" class="img-fluid rounded" style="max-height:150px;">
                    </div>
                </div>
            </div>

        </div>

    </div>
</form>

{{-- TinyMCE --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#page_content'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
        })
        .catch(error => console.error(error));

    // Slug auto generate
    document.getElementById('page_heading').addEventListener('input', function () {
        document.getElementById('slug_preview').value = this.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-');
    });

    // Banner preview
    document.getElementById('bannerInput').addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('previewImg').src = e.target.result;
                document.getElementById('bannerPreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection