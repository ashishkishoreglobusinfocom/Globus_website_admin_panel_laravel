@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Categories</h4>
    @can('create-categories')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">+ Add Category</a>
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
                    <th>Sub Categories</th>
                    <th>Created By</th>
                    <th>Updated By</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $i => $category)
                {{-- Main Category Row --}}
                <tr class="table-light">
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td><code>{{ $category->slug }}</code></td>
                    <td>
                        <span class="badge bg-primary">{{ $category->children->count() }} subcategories</span>
                    </td>
                    <td>{{ $category->createdBy->name ?? '-' }}</td>
                    <td>{{ $category->updatedBy->name ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-categories')
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-categories')
                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $category->name }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>

                {{-- Sub Category Rows --}}
                @foreach($category->children as $child)
                <tr>
                    <td></td>
                    <td class="ps-4">
                        <span class="text-muted me-1">↳</span> {{ $child->name }}
                    </td>
                    <td><code>{{ $child->slug }}</code></td>
                    <td>-</td>
                    <td>{{ $child->createdBy->name ?? '-' }}</td>
                    <td>{{ $child->updatedBy->name ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-categories')
                        <a href="{{ route('admin.categories.edit', $child) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan
                        @can('delete-categories')
                        <form method="POST" action="{{ route('admin.categories.destroy', $child) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $child->name }}?')">Delete</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach

                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No categories found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection