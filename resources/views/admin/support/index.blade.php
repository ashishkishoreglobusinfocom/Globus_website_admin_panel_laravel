  @extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Support Requests</h4>
    <div class="d-flex gap-2">
        @can('create-support')
        <a href="{{ route('admin.support.create') }}" class="btn btn-primary btn-sm">+ Add Request</a>
        @endcan
        @can('view-support')
        <a href="{{ route('admin.support.csv', request()->query()) }}" class="btn btn-success btn-sm">Export CSV</a>
        @endcan
    </div>
</div>



{{-- Filters --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.support.index') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="new"         {{ request('status') === 'new'         ? 'selected' : '' }}>New</option>
                    <option value="in-progress" {{ request('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved"    {{ request('status') === 'resolved'    ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Source</label>
                <select name="source" class="form-select">
                    <option value="">All</option>
                    <option value="website" {{ request('source') === 'website' ? 'selected' : '' }}>Website</option>
                    <option value="admin"   {{ request('source') === 'admin'   ? 'selected' : '' }}>Admin</option>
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
            <div class="col-md-2">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Name, email, phone">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.support.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div style="font-size:22px;font-weight:600;color:#dc3545;">{{ $requests->where('status','new')->count() }}</div>
            <div style="font-size:12px;color:#6c757d;">New</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div style="font-size:22px;font-weight:600;color:#f59e0b;">{{ $requests->where('status','in-progress')->count() }}</div>
            <div style="font-size:12px;color:#6c757d;">In Progress</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div style="font-size:22px;font-weight:600;color:#10b981;">{{ $requests->where('status','resolved')->count() }}</div>
            <div style="font-size:12px;color:#6c757d;">Resolved</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center p-3">
            <div style="font-size:22px;font-weight:600;color:#6366f1;">{{ $requests->count() }}</div>
            <div style="font-size:12px;color:#6c757d;">Total</div>
        </div>
    </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Product</th>
                    <th>Status</th>
                    <th>Source</th>
                    <th>IP</th>
                    <th>By</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $i => $req)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $req->name }}</td>
                    <td>{{ $req->phone }}</td>
                    <td>{{ $req->email }}</td>
                    <td style="max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                        {{ $req->product_details }}
                    </td>
                    <td>
                        <span class="badge bg-{{ $req->status_badge }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $req->source === 'admin' ? 'bg-primary' : 'bg-info' }}">
                            {{ ucfirst($req->source) }}
                        </span>
                    </td>
                    <td style="font-size:11px;color:#6c757d;">{{ $req->ip_address }}</td>
                    <td style="font-size:12px;">{{ $req->createdBy->name ?? 'Website' }}</td>
                    <td style="font-size:12px;">{{ $req->created_at->format('d/m/Y H:i') }}</td>
                    <td class="d-flex gap-1">
                        <a href="{{ route('admin.support.show', $req) }}"
                           class="btn btn-sm btn-outline-primary">View</a>
                        @can('manage-support')
                        <form method="POST" action="{{ route('admin.support.destroy', $req) }}">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Delete this request?')">Del</button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center text-muted py-4">No requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection