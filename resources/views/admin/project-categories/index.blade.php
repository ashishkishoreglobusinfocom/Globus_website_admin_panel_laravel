@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Project Categories</h4>
    @can('create-project-categories')
    <a href="{{ route('admin.project-categories.create') }}" class="btn btn-primary btn-sm">+ Add Category</a>
    @endcan
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Projects</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $i => $category)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $category->name }}</td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>
                        <span class="badge bg-primary">{{ $category->projects_count }}</span>
                    </td>
                    <td>
                        @can('edit-project-categories')
                        <form method="POST" action="{{ route('admin.project-categories.toggle-status', $category) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm {{ $category->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $category->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $category->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($category->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $category->createdBy->name ?? '-' }}</td>
                    <td>{{ $category->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-project-categories')
                        <a href="{{ route('admin.project-categories.edit', $category) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-project-categories')
                        <form method="POST" action="{{ route('admin.project-categories.destroy', $category) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $category->name }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection