@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Blog</h4>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

@if($errors->any())
    <div class="alert alert-danger mb-4">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.blogs.update', $blog) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="row g-4">

        {{-- Left --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Blog Content</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $blog->title) }}">
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" class="form-control bg-light" value="{{ $blog->slug }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Excerpt</label>
                        <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $blog->excerpt) }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Content</label>
                        <textarea name="content" id="blogContent" class="form-control" rows="15">{{ old('content', $blog->content) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">SEO / Meta</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Title</label>
                        <input type="text" name="meta_title" class="form-control"
                               value="{{ old('meta_title', $blog->meta_title) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', $blog->meta_description) }}</textarea>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control"
                               value="{{ old('meta_keywords', $blog->meta_keywords) }}">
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
                            <option value="draft"     {{ $blog->status === 'draft'      ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ $blog->status === 'published'  ? 'selected' : '' }}>Published</option>
                        </select>
                    </div>
                    @if($blog->published_at)
                    <div class="mb-3">
                        <small class="text-muted">Published: {{ $blog->published_at->format('d/m/Y H:i') }}</small>
                    </div>
                    @endif
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Tags</label>
                        <div style="max-height:150px;overflow-y:auto;border:1px solid #dee2e6;border-radius:8px;padding:8px;">
                            @foreach($tags as $tag)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="tags[]" value="{{ $tag->id }}"
                                       id="tag_{{ $tag->id }}"
                                       {{ $blog->tags->contains($tag->id) ? 'checked' : '' }}>
                                <label class="form-check-label" for="tag_{{ $tag->id }}" style="font-size:13px;">
                                    {{ $tag->name }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary w-100">Update Blog</button>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Thumbnail Image</div>
                <div class="card-body">
                    @if($blog->thumbnail)
                        <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                             class="img-fluid rounded mb-2" style="max-height:100px;">
                    @endif
                    <input type="file" name="thumbnail" class="form-control" accept="image/*" id="thumbnailInput">
                    <small class="text-muted d-block mt-1">Leave empty to keep current.</small>
                    <div id="thumbnailPreview" class="mt-2" style="display:none;">
                        <img id="thumbImg" src="" class="img-fluid rounded" style="max-height:120px;">
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">OG Image (Social Share)</div>
                <div class="card-body">
                    @if($blog->og_image)
                        <img src="{{ asset('storage/' . $blog->og_image) }}"
                             class="img-fluid rounded mb-2" style="max-height:100px;">
                    @endif
                    <input type="file" name="og_image" class="form-control" accept="image/*" id="ogInput">
                    <small class="text-muted d-block mt-1">Leave empty to keep current.</small>
                    <div id="ogPreview" class="mt-2" style="display:none;">
                        <img id="ogImg" src="" class="img-fluid rounded" style="max-height:120px;">
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold border-bottom">Stats</div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:13px;color:#6c757d;">Views</span>
                        <strong>{{ number_format($blog->views) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="font-size:13px;color:#6c757d;">Likes</span>
                        <strong>{{ $blog->likes()->count() }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span style="font-size:13px;color:#6c757d;">Comments</span>
                        <strong>{{ $blog->comments()->count() }}</strong>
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