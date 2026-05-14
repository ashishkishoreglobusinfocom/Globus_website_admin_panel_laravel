@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-0">{{ $event->name }} — Images</h4>
        <small class="text-muted">{{ $images->count() }} images total</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
        @can('create-events')
        <a href="{{ route('admin.events.images.create', $event) }}" class="btn btn-sm btn-primary">+ Upload Images</a>
        @endcan
    </div>
</div>



<div class="row g-3">
    @forelse($images as $image)
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <img src="{{ asset('storage/' . $image->image) }}"
                 alt="{{ $image->alt ?? $image->name }}"
                 style="width:100%;height:180px;object-fit:cover;border-radius:8px 8px 0 0;">
            <div class="card-body p-3">
                @if($image->name)
                    <div class="fw-semibold" style="font-size:13px;">{{ $image->name }}</div>
                @endif
                @if($image->alt)
                    <div class="text-muted" style="font-size:12px;">Alt: {{ $image->alt }}</div>
                @endif
                @if($image->mini_description)
                    <div class="text-muted mt-1" style="font-size:12px;">{{ Str::limit($image->mini_description, 60) }}</div>
                @endif
                <div class="mt-2 pt-2 border-top d-flex justify-content-between align-items-center">
                    <div>
                        <div style="font-size:11px;color:#6c757d;">{{ $image->createdBy->name ?? '-' }}</div>
                        <div style="font-size:11px;color:#6c757d;">{{ $image->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    @can('delete-events')
                    <form method="POST" action="{{ route('admin.events.images.destroy', [$event, $image]) }}">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Delete this image?')">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center text-muted py-5">No images uploaded yet.</div>
    </div>
    @endforelse
</div>
@endsection