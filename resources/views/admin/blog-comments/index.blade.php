@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Blog Comments</h4>
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-sm btn-outline-secondary">Back to Blogs</a>
</div>


{{-- Filter --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="d-flex gap-3 align-items-end">
            <div>
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="pending"  {{ request('status') === 'pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.blog-comments.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Blog</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Comment</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $i => $comment)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:12px;">
                        {{ $comment->blog->title ?? '-' }}
                    </td>
                    <td>{{ $comment->name }}</td>
                    <td style="font-size:12px;">{{ $comment->email }}</td>
                    <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:13px;">
                        {{ $comment->comment }}
                    </td>
                    <td>
                        @php
                            $badges = ['pending' => 'warning', 'approved' => 'success', 'rejected' => 'danger'];
                        @endphp
                        <span class="badge bg-{{ $badges[$comment->status] ?? 'secondary' }} text-dark">
                            {{ ucfirst($comment->status) }}
                        </span>
                    </td>
                    <td style="font-size:12px;">{{ $comment->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            @if($comment->status !== 'approved')
                            <form method="POST" action="{{ route('admin.blog-comments.status', $comment) }}">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-sm btn-success">Approve</button>
                            </form>
                            @endif
                            @if($comment->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.blog-comments.status', $comment) }}">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-sm btn-warning">Reject</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.blog-comments.destroy', $comment) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this comment?')">Del</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No comments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection