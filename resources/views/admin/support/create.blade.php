@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Support Request</h4>
    <a href="{{ route('admin.support.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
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

<div class="card border-0 shadow-sm" style="max-width:650px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.support.store') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Customer Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" placeholder="Customer name">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Phone <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}" placeholder="10 digit number" maxlength="10">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" placeholder="Email address">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Product / Serial / Invoice / GEM ID <span class="text-danger">*</span></label>
                    <input type="text" name="product_details" class="form-control @error('product_details') is-invalid @enderror"
                           value="{{ old('product_details') }}" placeholder="Product details">
                    @error('product_details') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Organization Name / Location</label>
                    <input type="text" name="address" class="form-control"
                           value="{{ old('address') }}" placeholder="Organization name or location">
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Service / Installation Request <span class="text-danger">*</span></label>
                    <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                              rows="4" placeholder="Describe the issue or request">{{ old('message') }}</textarea>
                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <div class="alert alert-info" style="font-size:13px;">
                        <i class="bi bi-info-circle me-2"></i>
                        This request will be marked as <strong>Source: Admin</strong> and your IP will be recorded.
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary px-4">Submit Request</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection