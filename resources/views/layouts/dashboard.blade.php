@extends('layouts.admin')

@section('content')
<h4 class="mb-4">Dashboard</h4>
<div class="row g-3">
    @can('view-users')
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted" style="font-size:13px;">Total Users</div>
                <div class="fs-3 fw-semibold">{{ \App\Models\User::count() }}</div>
            </div>
        </div>
    </div>
    @endcan
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted" style="font-size:13px;">Your Role</div>
                <div class="fs-5 fw-semibold">{{ auth()->user()->getRoleNames()->first() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection