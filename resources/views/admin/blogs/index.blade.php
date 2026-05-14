@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Blogs</h4>
    <div class="d-flex gap-2">
        @can('view-blogs')
        <a href="{{ route('admin.blog-tags.index') }}" class="btn btn-outline-secondary btn-sm">Manage Tags</a>
        <a href="{{ route('admin.blog-comments.index') }}" class="btn btn-outline-info btn-sm">Comments</a>
        @endcan
        @can('create-blogs')
        <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary btn-sm">+ Add Blog</a>
        @endcan
    </div>
</div>



{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.blogs.index') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tag</label>
                <select name="tag_id" class="form-select">
                    <option value="">All Tags</option>
                    @foreach($tags as $tag)
                    <option value="{{ $tag->id }}" {{ request('tag_id') == $tag->id ? 'selected' : '' }}>
                        {{ $tag->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.blogs.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Thumbnail</th>
                    <th>Title</th>
                    <th>Tags</th>
                    <th>Views</th>
                    <th>Likes</th>
                    <th>Comments</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($blogs as $i => $blog)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @if($blog->thumbnail)
                            <img src="{{ asset('storage/' . $blog->thumbnail) }}"
                                 style="width:50px;height:40px;object-fit:cover;border-radius:6px;">
                        @else
                            <div style="width:50px;height:40px;background:#f0f0f0;border-radius:6px;display:flex;align-items:center;justify-content:center;">
                                <span style="font-size:10px;color:#999;">No img</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div style="font-weight:500;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                            {{ $blog->title }}
                        </div>
                        <small class="text-muted"><code>{{ $blog->slug }}</code></small>
                    </td>
                    <td>
                        @foreach($blog->tags as $tag)
                            <span class="badge bg-secondary" style="font-size:11px;">{{ $tag->name }}</span>
                        @endforeach
                    </td>
                    <td>{{ number_format($blog->views) }}</td>
                    <td>{{ $blog->likes()->count() }}</td>
                    <td>
                        <span class="badge bg-warning text-dark">{{ $blog->comments()->where('status','pending')->count() }} pending</span>
                        <span class="badge bg-success">{{ $blog->comments()->where('status','approved')->count() }} approved</span>
                    </td>
                    <td>
                        @can('edit-blogs')
                        <form method="POST" action="{{ route('admin.blogs.toggle-status', $blog) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm {{ $blog->status === 'published' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $blog->status === 'published' ? 'Published' : 'Draft' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $blog->status === 'published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($blog->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $blog->createdBy->name ?? '-' }}</td>
                    <td style="font-size:12px;">{{ $blog->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-1">
                        @can('edit-blogs')
                        <a href="{{ route('admin.blogs.edit', $blog) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-blogs')
                        <form method="POST" action="{{ route('admin.blogs.destroy', $blog) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $blog->title }}?')">Del</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">No blogs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection