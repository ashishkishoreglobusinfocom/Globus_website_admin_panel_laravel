@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Blog</h4>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">

        {{-- Left --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Blog Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="blogTitle"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="Blog title">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug <span class="text-muted" style="font-size:12px;">(auto-generated)</span></label>
                        <input type="text" id="slugPreview" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3"
                                  placeholder="Short description for listing page">{{ old('excerpt') }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Content</label>
                        <textarea name="content" id="blogContent" class="form-control" rows="15">{{ old('content') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">SEO / Meta</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control"
                               value="{{ old('meta_title') }}" placeholder="SEO title (60 chars recommended)">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3"
                                  placeholder="SEO description (160 chars recommended)">{{ old('meta_description') }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control"
                               value="{{ old('meta_keywords') }}" placeholder="keyword1, keyword2, keyword3">
                    </div>
                </div>
            </div>

        </div>

        {{-- Right --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Publish</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="draft"     {{ old('status','draft') === 'draft'     ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') === 'published' ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Tags</label>
                        <div style="max-height:150px;overflow-y:auto;border:1px solid #dee2e6;border-radius:8px;padding:8px;">
                            @foreach($tags as $tag)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="tags[]" value="{{ $tag->id }}"
                                       id="tag_{{ $tag->id }}"
                                       {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tag_{{ $tag->id }}" style="font-size:13px;">
                                    {{ $tag->name }}
                                </label>
                            </div>
                            @endforeach
                            @if($tags->isEmpty())
                                <small class="text-muted">No tags yet. <a href="{{ route('admin.blog-tags.index') }}">Add tags</a></small>
                            @endif
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">Save Blog</button>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Thumbnail Image</div>
                <div class="card-body">
                    <input type="file" name="thumbnail" class="form-control" accept="image/*" id="thumbnailInput">
                    <small class="text-muted d-block mt-1">Auto converts to WebP — Max 5MB</small>
                    <div id="thumbnailPreview" class="mt-2" style="display:none;">
                        <img id="thumbImg" src="" class="img-fluid rounded" style="max-height:120px;">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">OG Image (Social Share)</div>
                <div class="card-body">
                    <input type="file" name="og_image" class="form-control" accept="image/*" id="ogInput">
                    <small class="text-muted d-block mt-1">Recommended: 1200×630px — WebP</small>
                    <div id="ogPreview" class="mt-2" style="display:none;">
                        <img id="ogImg" src="" class="img-fluid rounded" style="max-height:120px;">
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#blogContent'), {
    toolbar: ['heading', '|', 'bold', 'italic', 'underline', 'strikethrough', '|',
              'link', 'bulletedList', 'numberedList', '|',
              'blockQuote', 'insertTable', '|', 'undo', 'redo'],
}).catch(console.error);

document.getElementById('blogTitle').addEventListener('input', function() {
    document.getElementById('slugPreview').value = this.value
        .toLowerCase().trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/\s+/g, '-');
});

function previewImage(inputId, imgId, previewId) {
    document.getElementById(inputId).addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById(imgId).src = e.target.result;
                document.getElementById(previewId).style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
}
previewImage('thumbnailInput', 'thumbImg', 'thumbnailPreview');
previewImage('ogInput', 'ogImg', 'ogPreview');
</script>
@endsection