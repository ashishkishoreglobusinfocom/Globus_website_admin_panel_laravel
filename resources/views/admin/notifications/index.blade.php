@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Notifications</h4>
    @can('create-notifications')
    <a href="{{ route('admin.notifications.create') }}" class="btn btn-primary btn-sm">+ Add Notification</a>
    @endcan
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Preview</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $i => $notification)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $notification->title }}</td>
                    <td>
                        @php
                            $badges = [
                                'pdf'     => 'bg-danger',
                                'image'   => 'bg-info',
                                'content' => 'bg-primary',
                                'url'     => 'bg-warning text-dark',
                                'youtube' => 'bg-danger',
                            ];
                        @endphp
                        <span class="badge {{ $badges[$notification->type] ?? 'bg-secondary' }}">
                            {{ strtoupper($notification->type) }}
                        </span>
                    </td>
                    <td>
                        @if($notification->type === 'pdf' && $notification->file)
                            <a href="{{ asset('storage/' . $notification->file) }}" target="_blank" class="btn btn-sm btn-outline-danger">View PDF</a>
                        @elseif($notification->type === 'image' && $notification->file)
                            <img src="{{ asset('storage/' . $notification->file) }}" style="height:40px;border-radius:4px;">
                        @elseif($notification->type === 'content')
                            <span class="text-muted" style="font-size:12px;">{{ Str::limit(strip_tags($notification->content), 40) }}</span>
                        @elseif($notification->type === 'url')
                            <a href="{{ $notification->url }}" target="_blank" class="btn btn-sm btn-outline-warning">Visit URL</a>
                        @elseif($notification->type === 'youtube')
                            <a href="{{ $notification->youtube_url }}" target="_blank" class="btn btn-sm btn-outline-danger">Watch</a>
                        @endif
                    </td>
                    <td>
                        @can('edit-notifications')
                        <form method="POST" action="{{ route('admin.notifications.toggle-status', $notification) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm {{ $notification->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $notification->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $notification->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($notification->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $notification->createdBy->name ?? '-' }}</td>
                    <td>{{ $notification->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-notifications')
                        <a href="{{ route('admin.notifications.edit', $notification) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-notifications')
                        <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $notification->title }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No notifications found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection