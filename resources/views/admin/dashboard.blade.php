@extends('layouts.admin')

@section('content')

<div class="mb-4">
    <h4 class="mb-0">Dashboard</h4>
    <small class="text-muted">Welcome back, <strong>{{ auth()->user()->name }}</strong> — {{ now()->format('l, d M Y') }}</small>
</div>

<div class="row g-4">

    @if(isset($stats['users']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #6366f1 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">TOTAL USERS</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['users'] }}</div>
                    <a href="{{ route('admin.users.index') }}" style="font-size:12px;" class="text-decoration-none text-muted">View all →</a>
                </div>
                <div style="background:#ede9fe;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#6366f1" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['products']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #10b981 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">TOTAL PRODUCTS</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['products'] }}</div>
                    <span style="font-size:12px;" class="text-success">{{ $stats['active_products'] }} active</span>
                    <a href="{{ route('admin.products.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
                </div>
                <div style="background:#d1fae5;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#10b981" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['categories']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #f59e0b !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">CATEGORIES</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['categories'] }}</div>
                    <span style="font-size:12px;" class="text-muted">{{ $stats['subcategories'] }} subcategories</span>
                    <a href="{{ route('admin.categories.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
                </div>
                <div style="background:#fef3c7;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['catalogs']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef4444 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">CATALOGS</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['catalogs'] }}</div>
                    <a href="{{ route('admin.catalogs.index') }}" style="font-size:12px;" class="text-decoration-none text-muted">View all →</a>
                </div>
                <div style="background:#fee2e2;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['pages']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #3b82f6 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">PAGES</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['pages'] }}</div>
                    <span style="font-size:12px;" class="text-success">{{ $stats['published_pages'] }} published</span>
                    <a href="{{ route('admin.pages.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
                </div>
                <div style="background:#dbeafe;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['notifications']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #8b5cf6 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">NOTIFICATIONS</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['notifications'] }}</div>
                    <span style="font-size:12px;" class="text-success">{{ $stats['active_notifications'] }} active</span>
                    <a href="{{ route('admin.notifications.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
                </div>
                <div style="background:#ede9fe;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#8b5cf6" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif

    @if(isset($stats['contacts']))
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #14b8a6 !important;">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted mb-1" style="font-size:12px;">CONTACTS</div>
                    <div class="fw-bold" style="font-size:28px;">{{ $stats['contacts'] }}</div>
                    <span style="font-size:12px;" class="text-info">{{ $stats['today_contacts'] }} today</span>
                    <a href="{{ route('admin.contacts.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
                </div>
                <div style="background:#ccfbf1;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#14b8a6" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.77 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l.91-.91a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17z"/></svg>
                </div>
            </div>
        </div>
    </div>
    @endif
	@if(isset($stats['support_total']))
	<div class="col-md-3">
		<div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ef4444 !important;">
			<div class="card-body d-flex justify-content-between align-items-center">
				<div>
					<div class="text-muted mb-1" style="font-size:12px;">SUPPORT REQUESTS</div>
					<div class="fw-bold" style="font-size:28px;">{{ $stats['support_total'] }}</div>
					<span style="font-size:12px;" class="text-danger">{{ $stats['support_new'] }} new</span>
					<a href="{{ route('admin.support.index') }}" style="font-size:12px;" class="text-decoration-none text-muted ms-2">View all →</a>
				</div>
				<div style="background:#fee2e2;border-radius:12px;width:50px;height:50px;display:flex;align-items:center;justify-content:center;">
					<i class="bi bi-headset" style="font-size:22px;color:#ef4444;"></i>
				</div>
			</div>
		</div>
	</div>
	@endif
	
	

</div>
@endsection