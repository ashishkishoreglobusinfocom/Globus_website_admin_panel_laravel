@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">Upload Images</h4>
        <small class="text-muted">Event: {{ $event->name }}</small>
    </div>
    <a href="{{ route('admin.events.images.index', $event) }}" class="btn btn-sm btn-outline-secondary">Back</a>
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
        <form method="POST" action="{{ route('admin.events.images.store', $event) }}"
              enctype="multipart/form-data" id="uploadForm">
            @csrf

            {{-- File Input -- visible --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Select Images</label>
                <input type="file" name="images[]" id="imageInput"
                       multiple accept="image/*"
                       class="form-control">
                <small class="text-muted">Multiple images supported — Auto converts to WebP — Max 5MB each</small>
            </div>

            {{-- Preview + Fields --}}
            <div id="previewContainer" class="row g-3 mb-4"></div>

            <button type="submit" class="btn btn-primary px-4" id="submitBtn" style="display:none;">
                <i class="bi bi-cloud-upload me-2"></i>Upload All Images
            </button>

        </form>
    </div>
</div>

<script>
const imageInput = document.getElementById('imageInput');
const previewContainer = document.getElementById('previewContainer');
const submitBtn = document.getElementById('submitBtn');

imageInput.addEventListener('change', function() {
    previewContainer.innerHTML = '';

    if (this.files.length === 0) {
        submitBtn.style.display = 'none';
        return;
    }

    Array.from(this.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = (e) => {
            const col = document.createElement('div');
            col.className = 'col-md-3';
            col.innerHTML = `
                <div class="card border-0 shadow-sm">
                    <img src="${e.target.result}"
                         style="width:100%;height:150px;object-fit:cover;border-radius:8px 8px 0 0;"
                         alt="preview">
                    <div class="card-body p-2">
                        <div class="mb-2">
                            <input type="text" name="names[]"
                                   class="form-control form-control-sm"
                                   placeholder="Image name"
                                   value="${file.name.replace(/\.[^/.]+$/, '')}">
                        </div>
                        <div class="mb-2">
                            <input type="text" name="alts[]"
                                   class="form-control form-control-sm"
                                   placeholder="Alt text">
                        </div>
                        <div>
                            <textarea name="mini_descriptions[]"
                                      class="form-control form-control-sm"
                                      rows="2"
                                      placeholder="Mini description"></textarea>
                        </div>
                    </div>
                </div>`;
            previewContainer.appendChild(col);
        };
        reader.readAsDataURL(file);
    });

    submitBtn.style.display = 'block';
});
</script>
@endsection