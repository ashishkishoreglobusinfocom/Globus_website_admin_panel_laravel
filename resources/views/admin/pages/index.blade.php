@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Pages</h4>
    @can('create-pages')
    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary btn-sm">+ Add Page</a>
    @endcan
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Heading</th>
                    <th>Category</th>
                    <th>Slug</th>
                    <th>Status</th>
					<th>Created By</th>
					<th>Updated By</th>
					<th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pages as $i => $page)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $page->page_heading }}</td>
                    <td>{{ $page->category->name ?? '-' }}</td>
                    <td><code>{{ $page->slug }}</code></td>
                    <td>
                        @if($page->status === 'published')
                            <span class="badge bg-success">Published</span>
                        @else
                            <span class="badge bg-secondary">Draft</span>
                        @endif
                    </td>
					<td>{{ $page->createdBy->name ?? '-' }}</td>
					<td>{{ $page->updatedBy->name ?? '-' }}</td>
					<td>{{ $page->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-pages')
                        <a href="{{ route('admin.pages.edit', $page) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan

                        @can('delete-pages')
                        <form method="POST" action="{{ route('admin.pages.destroy', $page) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $page->page_heading }}?')">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No pages found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection