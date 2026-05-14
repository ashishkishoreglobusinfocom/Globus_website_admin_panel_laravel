@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Page</h4>
    <a href="{{ route('admin.pages.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

<form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="row g-4">
        {{-- Left Column --}}
        <div class="col-md-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Page Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Page Heading <span class="text-danger">*</span></label>
                        <input type="text" name="page_heading" id="page_heading"
                               class="form-control @error('page_heading') is-invalid @enderror"
                               value="{{ old('page_heading', $page->page_heading) }}">
                        @error('page_heading') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control bg-light" value="{{ $page->slug }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Page Content</label>
                        <textarea name="page_content" id="page_content" class="form-control" rows="10">{{ old('page_content', $page->page_content) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Meta Information</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control"
                               value="{{ old('meta_title', $page->meta_title) }}" placeholder="SEO title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $page->meta_description) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control"
                               value="{{ old('meta_keywords', $page->meta_keywords) }}">
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-md-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Publish</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft" {{ $page->status === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ $page->status === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $page->category_id == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Page</button>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">Banner Image</div>
                <div class="card-body">
                    @if($page->banner)
                        <img src="{{ asset('storage/' . $page->banner) }}" class="img-fluid mb-2 rounded">
                    @endif
                    <input type="file" name="banner" class="form-control" accept="image/*">
                    <small class="text-muted">JPG, PNG, SVG — Max 2MB</small>
                </div>
            </div>

        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#page_content'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
        })
        .catch(error => console.error(error));
</script>
@endsection