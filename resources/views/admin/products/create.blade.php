@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Product</h4>
    <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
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

<form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">

        {{-- Left Column --}}
        <div class="col-lg-8">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Product Info</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Product Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Enter product name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Alt Name</label>
                            <input type="text" name="alt_name" class="form-control"
                                   value="{{ old('alt_name') }}" placeholder="Alternative name">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Short Description</label>
                            <textarea name="short_description" class="form-control" rows="3"
                                      placeholder="Brief description">{{ old('short_description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Long Description</label>
                            <textarea name="long_description" id="long_description" class="form-control" rows="10">{{ old('long_description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Meta Information</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control"
                                   value="{{ old('meta_title') }}" placeholder="SEO title">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Description</label>
                            <textarea name="meta_description" class="form-control" rows="3"
                                      placeholder="SEO description">{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Meta Keywords</label>
                            <input type="text" name="meta_keywords" class="form-control"
                                   value="{{ old('meta_keywords') }}" placeholder="keyword1, keyword2, keyword3">
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Right Column --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Publish</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" id="categorySelect">
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Sub Category</label>
                        <select name="sub_category_id" class="form-select" id="subCategorySelect">
                            <option value="">-- Select Sub Category --</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rating (out of 5)</label>
                        <select name="rating" class="form-select">
                            <option value="0" {{ old('rating', '0') == '0' ? 'selected' : '' }}>No Rating</option>
                            <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>1 ★</option>
                            <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>2 ★★</option>
                            <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>3 ★★★</option>
                            <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>4 ★★★★</option>
                            <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>5 ★★★★★</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save Product</button>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold border-bottom">Thumbnail Image</div>
                <div class="card-body">
                    <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                    <small class="text-muted d-block mt-1">Auto converts to WebP — Max 5MB</small>
                    <div id="imagePreview" class="mt-3" style="display:none;">
                        <img id="previewImg" src="" class="img-fluid rounded" style="max-height:150px;">
                    </div>
                </div>
            </div>

        </div>
    </div>
</form>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#long_description'), {
    toolbar: ['heading', '|', 'bold', 'italic', 'underline', '|', 'link', 'bulletedList', 'numberedList', '|', 'blockQuote', 'insertTable', '|', 'undo', 'redo'],
}).catch(error => console.error(error));

// Image preview
document.getElementById('imageInput').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

// Sub category load on category change
document.getElementById('categorySelect').addEventListener('change', function() {
    const categoryId = this.value;
    const subSelect = document.getElementById('subCategorySelect');
    subSelect.innerHTML = '<option value="">-- Select Sub Category --</option>';
//alert(categoryId);
    if (categoryId) {
        fetch('/admin/get-subcategories/' + categoryId)
            .then(res => res.json())
            .then(data => {
                data.forEach(sub => {
                    subSelect.innerHTML += `<option value="${sub.id}">${sub.name}</option>`;
                });
            });
    }
});
</script>
@endsection