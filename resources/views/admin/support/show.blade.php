@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Support Request #{{ $support->id }}</h4>
    <a href="{{ route('admin.support.index') }}" class="btn btn-sm btn-outline-secondary">Back</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold border-bottom">Request Details</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td style="width:160px;color:#6c757d;font-size:13px;">Name</td>
                        <td><strong>{{ $support->name }}</strong></td>
                    </tr>
                    <tr>
                        <td style="color:#6c757d;font-size:13px;">Phone</td>
                        <td>{{ $support->phone }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6c757d;font-size:13px;">Email</td>
                        <td>{{ $support->email }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6c757d;font-size:13px;">Product Details</td>
                        <td>{{ $support->product_details }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6c757d;font-size:13px;">Address / Org</td>
                        <td>{{ $support->address ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#6c757d;font-size:13px;">Message</td>
                        <td>{{ $support->message }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Meta Info --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold border-bottom">Meta Info</div>
            <div class="card-body">
                <div class="mb-3">
                    <div style="font-size:12px;color:#6c757d;">Source</div>
                    <span class="badge {{ $support->source === 'admin' ? 'bg-primary' : 'bg-info' }}">
                        {{ ucfirst($support->source) }}
                    </span>
                </div>
                <div class="mb-3">
                    <div style="font-size:12px;color:#6c757d;">IP Address</div>
                    <code>{{ $support->ip_address ?? '-' }}</code>
                </div>
                <div class="mb-3">
                    <div style="font-size:12px;color:#6c757d;">Submitted By</div>
                    <div>{{ $support->createdBy->name ?? 'Website User' }}</div>
                </div>
                <div>
                    <div style="font-size:12px;color:#6c757d;">Date</div>
                    <div>{{ $support->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
        </div>

        {{-- Status Update --}}
        @can('manage-support')
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold border-bottom">Update Status</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.support.status', $support) }}">
                    @csrf
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="new"         {{ $support->status === 'new'         ? 'selected' : '' }}>🔴 New</option>
                            <option value="in-progress" {{ $support->status === 'in-progress' ? 'selected' : '' }}>🟡 In Progress</option>
                            <option value="resolved"    {{ $support->status === 'resolved'    ? 'selected' : '' }}>🟢 Resolved</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
        @endcan
    </div>
</div>
@endsection