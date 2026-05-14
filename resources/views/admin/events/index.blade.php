@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Events</h4>
    @can('create-events')
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">+ Add Event</a>
    @endcan
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Event Name</th>
                    <th>Images</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $i => $event)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        <div>{{ $event->name }}</div>
                        @if($event->description)
                            <small class="text-muted">{{ Str::limit($event->description, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.events.images.index', $event) }}"
                           class="btn btn-sm btn-outline-info">
                            <i class="bi bi-images"></i> {{ $event->images_count }} Images
                        </a>
                    </td>
                    <td>
                        @can('edit-events')
                        <form method="POST" action="{{ route('admin.events.toggle-status', $event) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm {{ $event->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $event->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $event->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($event->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $event->createdBy->name ?? '-' }}</td>
                    <td>{{ $event->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-events')
                        <a href="{{ route('admin.events.edit', $event) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-events')
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $event->name }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No events found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection