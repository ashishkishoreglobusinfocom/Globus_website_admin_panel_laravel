@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Add Event</h4>
    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

<div class="card border-0 shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.events.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Event Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" placeholder="Enter event name">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="4"
                          placeholder="Brief event description">{{ old('description') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Create Event</button>
        </form>
    </div>
</div>
@endsection