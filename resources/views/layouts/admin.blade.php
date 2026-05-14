<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Globus Infocom</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f4f6f9; margin: 0; overflow-x: hidden; }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background: #1e2a3a;
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            z-index: 100;
            transition: width 0.25s ease;
            overflow: hidden;
        }
        .sidebar.collapsed { width: 60px; }

        /* Brand */
        .sidebar .brand {
            padding: 16px 20px;
            color: #fff;
            font-size: 15px;
            font-weight: 600;
            border-bottom: 1px solid #2d3f53;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
            min-height: 56px;
            flex-shrink: 0;
        }
        .sidebar.collapsed .brand-text { display: none; }
        .sidebar .brand img.logo {
            width: 30px;
            height: 30px;
            object-fit: contain;
            flex-shrink: 0;
        }

        /* Toggle button */
        .sidebar-toggle {
            background: none;
            border: none;
            color: #adb5bd;
            padding: 8px 20px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            border-bottom: 1px solid #2d3f53;
            flex-shrink: 0;
        }
        .sidebar-toggle:hover { color: #fff; }
        .sidebar.collapsed .sidebar-toggle { justify-content: center; padding: 8px; }

        /* Nav */
        .sidebar nav {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 6px 0;
            scrollbar-width: thin;
            scrollbar-color: #2d3f53 transparent;
        }
        .sidebar nav::-webkit-scrollbar { width: 4px; }
        .sidebar nav::-webkit-scrollbar-thumb { background: #2d3f53; border-radius: 4px; }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 9px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 13px;
            transition: all 0.15s;
            border-left: 3px solid transparent;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover { background: #2d3f53; color: #fff; border-left-color: #4f8ef7; }
        .sidebar .nav-link.active { background: #2d3f53; color: #fff; border-left-color: #4f8ef7; }
        .sidebar .nav-link i { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0; }
        .sidebar .nav-link .link-text { opacity: 1; transition: opacity 0.2s; }
        .sidebar.collapsed .nav-link { padding: 9px; justify-content: center; border-left: none; border-bottom: none; }
        .sidebar.collapsed .nav-link .link-text { display: none; }
        .sidebar.collapsed .nav-link:hover { border-left: none; }
        .sidebar.collapsed .nav-link.active { border-left: none; }

        /* Tooltip for collapsed */
        .sidebar.collapsed .nav-link { position: relative; }
        .sidebar.collapsed .nav-link:hover::after {
            content: attr(data-title);
            position: absolute;
            left: 65px;
            background: #1e2a3a;
            color: #fff;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 999;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .sidebar-section {
            padding: 10px 20px 3px;
            font-size: 10px;
            color: #4f6a85;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            white-space: nowrap;
        }
        .sidebar.collapsed .sidebar-section { display: none; }

        /* Main */
        .main-content {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }
        .main-content.expanded { margin-left: 60px; }

        .topbar {
            background: #fff;
            padding: 12px 24px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        .content-area { padding: 24px; flex: 1; }

        /* Footer */
        .admin-footer {
            background: #fff;
            border-top: 1px solid #e0e0e0;
            padding: 10px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #6c757d;
            flex-wrap: wrap;
            gap: 8px;
        }
        .refresh-btn {
            background: #f4f6f9;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 4px 12px;
            font-size: 12px;
            color: #555;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.15s;
        }
        .refresh-btn:hover { background: #e9ecef; color: #1e2a3a; }
        #live-time { font-weight: 500; color: #1e2a3a; }
    </style>
</head>
<body>

{{-- Sidebar --}}
<div class="sidebar" id="sidebar">
    {{-- Brand / Logo --}}
    <div class="brand">
        @if(\App\Models\Setting::get('logo'))
            <img src="{{ asset('storage/' . \App\Models\Setting::get('logo')) }}" alt="Logo" class="logo">
        @else
            <i class="bi bi-hexagon-fill" style="color:#4f8ef7;font-size:20px;flex-shrink:0;"></i>
        @endif
        <span class="brand-text">Globus Infocom</span>
    </div>

    {{-- Toggle Button --}}
    <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
        <i class="bi bi-layout-sidebar-reverse" id="toggleIcon"></i>
    </button>

    <nav id="sidebarNav">

        {{-- Main --}}
        <div class="sidebar-section">Main</div>
        <a href="{{ route('admin.dashboard') }}" data-title="Dashboard"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span class="link-text">Dashboard</span>
        </a>

        {{-- Content --}}
        @canany(['view-categories', 'view-pages', 'view-catalogs', 'view-products'])
        <div class="sidebar-section">Content</div>
        @endcanany

        @can('view-categories')
        <a href="{{ route('admin.categories.index') }}" data-title="Categories"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="bi bi-folder2"></i>
            <span class="link-text">Categories</span>
        </a>
        @endcan
			

		@can('view-events')
		<a href="{{ route('admin.events.index') }}" data-title="Events Gallery"
		   class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
			<i class="bi bi-images"></i>
			<span class="link-text">Events Gallery</span>
		</a>
		@endcan
		
		
        @can('view-pages')
        <a href="{{ route('admin.pages.index') }}" data-title="Pages"
           class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <span class="link-text">Pages</span>
        </a>
        @endcan

        @can('view-products')
        <a href="{{ route('admin.products.index') }}" data-title="Products"
           class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i>
            <span class="link-text">Products</span>
        </a>
        @endcan

        @can('view-catalogs')
        <a href="{{ route('admin.catalogs.index') }}" data-title="Catalogs"
           class="nav-link {{ request()->routeIs('admin.catalogs.*') ? 'active' : '' }}">
            <i class="bi bi-journal-richtext"></i>
            <span class="link-text">Catalogs</span>
        </a>
        @endcan

        {{-- Communication --}}
        @canany(['view-notifications', 'view-contacts'])
        <div class="sidebar-section">Communication</div>
        @endcanany

        @can('view-notifications')
        <a href="{{ route('admin.notifications.index') }}" data-title="Notifications"
           class="nav-link {{ request()->routeIs('admin.notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span class="link-text">Notifications</span>
        </a>
        @endcan

        @can('view-contacts')
        <a href="{{ route('admin.contacts.index') }}" data-title="Contacts"
           class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">
            <i class="bi bi-envelope"></i>
            <span class="link-text">Contacts</span>
        </a>
        @endcan
		
		@can('view-support')
		<a href="{{ route('admin.support.index') }}" data-title="Support Requests"
		   class="nav-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
			<i class="bi bi-headset"></i>
			<span class="link-text">Support</span>
		</a>
		@endcan

        {{-- Admin --}}
        @canany(['view-users', 'view-settings'])
        <div class="sidebar-section">Admin</div>
        @endcanany

        @can('view-users')
        <a href="{{ route('admin.users.index') }}" data-title="Users"
           class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span class="link-text">Users</span>
        </a>
        <a href="{{ route('admin.permissions.index') }}" data-title="Permissions"
           class="nav-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i>
            <span class="link-text">Permissions</span>
        </a>
        @endcan
		


        @can('view-settings')
        <a href="{{ route('admin.settings.index') }}" data-title="Settings"
           class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span class="link-text">Settings</span>
        </a>
        @endcan
		
		

        @role('admin')
        <a href="{{ route('admin.system.index') }}" data-title="System Tools"
           class="nav-link {{ request()->routeIs('admin.system.*') ? 'active' : '' }}">
            <i class="bi bi-tools"></i>
            <span class="link-text">System Tools</span>
        </a>
        @endrole
		
		@canany(['view-project-categories', 'view-projects'])
<div class="sidebar-section">Projects</div>
@endcanany

@can('view-project-categories')
<a href="{{ route('admin.project-categories.index') }}" data-title="Project Categories"
   class="nav-link {{ request()->routeIs('admin.project-categories.*') ? 'active' : '' }}">
    <i class="bi bi-folder2"></i>
    <span class="link-text">Project Categories</span>
</a>
@endcan

@can('view-projects')
<a href="{{ route('admin.projects.index') }}" data-title="Projects"
   class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
    <i class="bi bi-folder2-open"></i>
    <span class="link-text">Projects</span>
</a>
@endcan
		
	@canany(['view-blogs', 'manage-blog-comments'])
	<div class="sidebar-section">Blog</div>
	@endcanany

	@can('view-blogs')
	<a href="{{ route('admin.blogs.index') }}" data-title="Blogs"
	   class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}">
		<i class="bi bi-pencil-square"></i>
		<span class="link-text">Blogs</span>
	</a>
	<a href="{{ route('admin.blog-tags.index') }}" data-title="Blog Tags"
	   class="nav-link {{ request()->routeIs('admin.blog-tags.*') ? 'active' : '' }}">
		<i class="bi bi-tags"></i>
		<span class="link-text">Blog Tags</span>
	</a>
	@endcan

	@can('manage-blog-comments')
	<a href="{{ route('admin.blog-comments.index') }}" data-title="Blog Comments"
	   class="nav-link {{ request()->routeIs('admin.blog-comments.*') ? 'active' : '' }}">
		<i class="bi bi-chat-dots"></i>
		<span class="link-text">Blog Comments</span>
	</a>
	@endcan
    </nav>
</div>

{{-- Main --}}
<div class="main-content" id="mainContent">

    {{-- Topbar --}}
    <div class="topbar">
        <span style="font-size:14px; color:#555;">
            Welcome, <strong>{{ auth()->user()->name }}</strong>
            <span class="badge ms-1" style="background:#ede9fe;color:#6366f1;font-weight:500;">
                {{ auth()->user()->getRoleNames()->first() }}
            </span>
        </span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </button>
        </form>
    </div>

    {{-- Content --}}
    <div class="content-area">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </div>

    {{-- Footer --}}
    <div class="admin-footer">
        <div class="d-flex align-items-center gap-3">
            <button class="refresh-btn" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <span><i class="bi bi-clock me-1"></i><span id="live-time"></span></span>
        </div>
        <div>
            <i class="bi bi-calendar3 me-1"></i>
            <span id="live-date"></span>
        </div>
        <div>
            <i class="bi bi-c-circle me-1"></i>
            {{ \App\Models\Setting::get('copyright', now()->year . ' Globus Infocom. All rights reserved.') }}
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Sidebar toggle — state localStorage me save
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');
const toggleIcon = document.getElementById('toggleIcon');

if (localStorage.getItem('sidebarCollapsed') === 'true') {
    sidebar.classList.add('collapsed');
    mainContent.classList.add('expanded');
    toggleIcon.className = 'bi bi-layout-sidebar';
}

document.getElementById('sidebarToggle').addEventListener('click', function() {
    sidebar.classList.toggle('collapsed');
    mainContent.classList.toggle('expanded');
    const isCollapsed = sidebar.classList.contains('collapsed');
    localStorage.setItem('sidebarCollapsed', isCollapsed);
    toggleIcon.className = isCollapsed ? 'bi bi-layout-sidebar' : 'bi bi-layout-sidebar-reverse';
});

// Live clock
function updateTime() {
    const now = new Date();
    const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    document.getElementById('live-time').textContent = now.toLocaleTimeString('en-IN', {hour:'2-digit', minute:'2-digit', second:'2-digit'});
    document.getElementById('live-date').textContent = days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
}
updateTime();
setInterval(updateTime, 1000);
</script>

</body>
</html>