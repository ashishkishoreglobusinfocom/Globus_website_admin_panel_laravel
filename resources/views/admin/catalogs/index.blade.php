@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Catalogs</h4>
    @can('create-catalogs')
    <a href="{{ route('admin.catalogs.create') }}" class="btn btn-primary btn-sm">+ Add Catalog</a>
    @endcan
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Alt Name</th>
                    <th>Category</th>
                    <th>PDF</th>
                    <th>Status</th>
                    <th>Created By</th>
                    <th>Updated By</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($catalogs as $i => $catalog)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $catalog->name }}</td>
                    <td>{{ $catalog->alt_name ?? '-' }}</td>
                    <td>{{ $catalog->category->name ?? '-' }}</td>
                    <td>
                        <a href="{{ asset('storage/' . $catalog->pdf) }}" target="_blank"
                           class="btn btn-sm btn-outline-secondary">View PDF</a>
                    </td>
                    <td>
                        @can('edit-catalogs')
                        <form method="POST" action="{{ route('admin.catalogs.toggle-status', $catalog) }}">
                            @csrf
                            <button type="submit"
                                    class="btn btn-sm {{ $catalog->status === 'active' ? 'btn-success' : 'btn-secondary' }}">
                                {{ $catalog->status === 'active' ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                        @else
                            <span class="badge {{ $catalog->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($catalog->status) }}
                            </span>
                        @endcan
                    </td>
                    <td>{{ $catalog->createdBy->name ?? '-' }}</td>
                    <td>{{ $catalog->updatedBy->name ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        @can('edit-catalogs')
                        <a href="{{ route('admin.catalogs.edit', $catalog) }}"
                           class="btn btn-sm btn-outline-primary">Edit</a>
                        @endcan

                        @can('delete-catalogs')
                        <form method="POST" action="{{ route('admin.catalogs.destroy', $catalog) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete {{ $catalog->name }}?')">
                                Delete
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">No catalogs found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection