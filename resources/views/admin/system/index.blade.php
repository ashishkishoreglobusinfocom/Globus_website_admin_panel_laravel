@extends('layouts.admin')

@section('content')
<h4 class="mb-4">System Tools</h4>


<div class="row g-4">

    {{-- Clear All --}}
    <div class="col-12">
        <div class="card border-0 shadow-sm" style="border-left: 4px solid #ef4444 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-semibold">Clear Everything</div>
                    <small class="text-muted">Cache, Routes, Config, and Views — all will be cleared simultaneously.
</small>
                </div>
                <form method="POST" action="{{ route('admin.system.all') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger"
                            onclick="return confirm('Do you want to clear all caches?')">
                        Clear All Cache
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Cache --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #6366f1 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold mb-1">Application Cache</div>
                        <small class="text-muted">It clears the cache for database queries, sessions, and application data.</small>
                    </div>
                    <div style="background:#ede9fe;border-radius:10px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#6366f1" stroke-width="2" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.51"/></svg>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.system.cache') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm w-100">Clear Cache</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Route --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10b981 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold mb-1">Route Cache</div>
                        <small class="text-muted">Clear it after adding new routes or making changes to existing routes.</small>
                    </div>
                    <div style="background:#d1fae5;border-radius:10px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.system.route') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-success btn-sm w-100">Clear Route Cache</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Config --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold mb-1">Config Cache</div>
                        <small class="text-muted">Clear it after making changes to the <strong>.env</strong> or configuration files.</small>
                    </div>
                    <div style="background:#fef3c7;border-radius:10px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M4.93 4.93a10 10 0 0 0 0 14.14"/></svg>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.system.config') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-warning btn-sm w-100">Clear Config Cache</button>
                </form>
            </div>
        </div>
    </div>

    {{-- View --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #3b82f6 !important;">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="fw-semibold mb-1">View Cache</div>
                        <small class="text-muted">Clear compiled views after making changes to Blade templates.</small>
                    </div>
                    <div style="background:#dbeafe;border-radius:10px;width:42px;height:42px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.system.view') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-info btn-sm w-100">Clear View Cache</button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection