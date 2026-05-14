@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Notification</h4>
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
        <form method="POST" action="{{ route('admin.notifications.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title') }}" placeholder="Notification title">
                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" id="typeSelect">
                        <option value="">-- Select Type --</option>
                        <option value="content" {{ old('type') === 'content' ? 'selected' : '' }}>Content</option>
                        <option value="image"   {{ old('type') === 'image'   ? 'selected' : '' }}>Image</option>
                        <option value="pdf"     {{ old('type') === 'pdf'     ? 'selected' : '' }}>PDF</option>
                        <option value="url"     {{ old('type') === 'url'     ? 'selected' : '' }}>URL</option>
                        <option value="youtube" {{ old('type') === 'youtube' ? 'selected' : '' }}>YouTube</option>
                    </select>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- Content --}}
                <div class="col-12 type-field" id="field-content" style="display:none;">
                    <label class="form-label fw-semibold">Content</label>
                    <textarea name="content" id="content" class="form-control" rows="8">{{ old('content') }}</textarea>
                    @error('content') <div class="text-danger" style="font-size:13px;">{{ $message }}</div> @enderror
                </div>

                {{-- Image --}}
                <div class="col-12 type-field" id="field-image" style="display:none;">
                    <label class="form-label fw-semibold">Image <span class="text-muted" style="font-size:12px;">(Auto converts to WebP)</span></label>
                    <input type="file" name="file" class="form-control" accept="image/*" id="imageInput">
                    <small class="text-muted">Max 5MB</small>
                    <div id="imagePreview" class="mt-2" style="display:none;">
                        <img id="previewImg" src="" class="img-fluid rounded" style="max-height:200px;">
                    </div>
                </div>

                {{-- PDF --}}
                <div class="col-12 type-field" id="field-pdf" style="display:none;">
                    <label class="form-label fw-semibold">PDF File</label>
                    <input type="file" name="file" class="form-control" accept=".pdf">
                    <small class="text-muted">Max 5MB</small>
                    @error('file') <div class="text-danger" style="font-size:13px;">{{ $message }}</div> @enderror
                </div>

                {{-- URL --}}
                <div class="col-12 type-field" id="field-url" style="display:none;">
                    <label class="form-label fw-semibold">URL</label>
                    <input type="url" name="url" class="form-control @error('url') is-invalid @enderror"
                           value="{{ old('url') }}" placeholder="https://example.com">
                    @error('url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                {{-- YouTube --}}
                <div class="col-12 type-field" id="field-youtube" style="display:none;">
                    <label class="form-label fw-semibold">YouTube URL</label>
                    <input type="url" name="youtube_url" class="form-control @error('youtube_url') is-invalid @enderror"
                           value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=...">
                    @error('youtube_url') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div id="youtubePreview" class="mt-2" style="display:none;">
                        <iframe id="youtubeFrame" width="100%" height="250" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary px-4">Save Notification</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
let editor;

// Type select
document.getElementById('typeSelect').addEventListener('change', function() {
    document.querySelectorAll('.type-field').forEach(f => f.style.display = 'none');
    const type = this.value;
    if (type) {
        document.getElementById('field-' + type).style.display = 'block';
        if (type === 'content' && !editor) {
            ClassicEditor.create(document.querySelector('#content'), {
                toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'link', 'bulletedList', 'numberedList', '|', 'undo', 'redo'],
            }).then(e => editor = e).catch(console.error);
        }
    }
});

// Image preview
document.getElementById('imageInput')?.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// YouTube preview
document.querySelector('[name="youtube_url"]')?.addEventListener('input', function() {
    const url = this.value;
    const match = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/);
    if (match) {
        document.getElementById('youtubeFrame').src = 'https://www.youtube.com/embed/' + match[1];
        document.getElementById('youtubePreview').style.display = 'block';
    }
});

// Show field if old value exists
const oldType = "{{ old('type') }}";
if (oldType) {
    document.getElementById('typeSelect').value = oldType;
    document.getElementById('typeSelect').dispatchEvent(new Event('change'));
}
</script>
@endsection