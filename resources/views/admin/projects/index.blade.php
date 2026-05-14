@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Projects</h4>
    @can('create-projects')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm">+ Add Project</a>
    @endcan
</div>



{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.projects.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Category</label>
                <select name="project_category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('project_category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                    <th>Project Name</th>
                    <th>Category</th>
                    <th>PDF</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Updated By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $i => $project)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $project->name }}</td>
                    <td>{{ $project->projectCategory->name ?? '-' }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $project->pdf) }}" target="_blank"
                           class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-file-pdf"></i> View PDF
                        </a>
                    </td>
                    <td>
                        @can('edit-projects')
                        <form method="POST" action="{{ route('admin.projects.toggle-status', $project) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm {{ $project->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $project->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $project->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $project->createdBy->name ?? '-' }}</td>
                    <td>{{ $project->updatedBy->name ?? '-' }}</td>
                    <td>{{ $project->created_at->format('d/m/Y') }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-projects')
                        <a href="{{ route('admin.projects.edit', $project) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-projects')
                        <form method="POST" action="{{ route('admin.projects.destroy', $project) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $project->name }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No projects found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection