@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Notification</h4>
    <a href="{{ route('admin.notifications.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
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
        <form method="POST" action="{{ route('admin.notifications.update', $notification) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $notification->title) }}">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select" id="typeSelect">
                        <option value="content" {{ $notification->type === 'content' ? 'selected' : '' }}>Content</option>
                        <option value="image"   {{ $notification->type === 'image'   ? 'selected' : '' }}>Image</option>
                        <option value="pdf"     {{ $notification->type === 'pdf'     ? 'selected' : '' }}>PDF</option>
                        <option value="url"     {{ $notification->type === 'url'     ? 'selected' : '' }}>URL</option>
                        <option value="youtube" {{ $notification->type === 'youtube' ? 'selected' : '' }}>YouTube</option>
                    </select>
                </div>

                {{-- Content --}}
                <div class="col-12 type-field" id="field-content" style="display:none;">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="8">{{ old('content', $notification->content) }}</textarea>
                </div>

                {{-- Image --}}
                <div class="col-12 type-field" id="field-image" style="display:none;">
                    <label class="form-label fw-semibold">Image</label>
                    @if($notification->file && $notification->type === 'image')
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $notification->file) }}" class="img-fluid rounded" style="max-height:150px;">
                        </div>
                    @endif
                    <input type="file" name="file" class="form-control" accept="image/*">
                    <small class="text-muted">Leave empty to keep current. Auto converts to WebP.</small>
                </div>

                {{-- PDF --}}
                <div class="col-12 type-field" id="field-pdf" style="display:none;">
                    <label class="form-label fw-semibold">PDF File</label>
                    @if($notification->file && $notification->type === 'pdf')
                        <div class="mb-2">
                            <a href="{{ asset('storage/' . $notification->file) }}" target="_blank" class="btn btn-sm btn-outline-danger">View Current PDF</a>
                        </div>
                    @endif
                    <input type="file" name="file" class="form-control" accept=".pdf">
                    <small class="text-muted">Leave empty to keep current.</small>
                </div>

                {{-- URL --}}
                <div class="col-12 type-field" id="field-url" style="display:none;">
                    <label class="form-label fw-semibold">URL</label>
                    <input type="url" name="url" class="form-control"
                           value="{{ old('url', $notification->url) }}" placeholder="https://example.com">
                </div>

                {{-- YouTube --}}
                <div class="col-12 type-field" id="field-youtube" style="display:none;">
                    <label class="form-label fw-semibold">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control"
                           value="{{ old('youtube_url', $notification->youtube_url) }}"
                           placeholder="https://www.youtube.com/watch?v=..." id="youtubeInput">
                    @if($notification->youtube_url)
                    <div class="mt-2">
                        <iframe src="{{ $notification->getYoutubeEmbedUrl() }}" width="100%" height="250" frameborder="0" allowfullscreen id="youtubeFrame"></iframe>
                    </div>
                    @else
                    <div id="youtubePreview" style="display:none;" class="mt-2">
                        <iframe id="youtubeFrame" width="100%" height="250" frameborder="0" allowfullscreen></iframe>
                    </div>
                    @endif
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-4">Update Notification</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
let editor;

function showField(type) {
    document.querySelectorAll('.type-field').forEach(f => f.style.display = 'none');
    if (type) {
        document.getElementById('field-' + type).style.display = 'block';
        if (type === 'content' && !editor) {
            ClassicEditor.create(document.querySelector('#content'), {
                toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo'],
            }).then(e => editor = e).catch(console.error);
        }
    }
}

document.getElementById('typeSelect').addEventListener('change', function() {
    showField(this.value);
});

// Show current type on load
showField("{{ $notification->type }}");

document.getElementById('youtubeInput')?.addEventListener('input', function() {
    const match = this.value.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/);
    if (match) {
        document.getElementById('youtubeFrame').src = 'https://www.youtube.com/embed/' + match[1];
        const preview = document.getElementById('youtubePreview');
        if (preview) preview.style.display = 'block';
    }
});
</script>
@endsection