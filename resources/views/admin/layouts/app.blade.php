<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Dashboard') — AI Nexus Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
    <style>
        body { background: #f1f5f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #0f172a; min-height: 100vh; width: 260px; flex-shrink: 0; }
        .sidebar a { display: flex; align-items: center; gap: 10px; padding: 10px 16px; border-radius: 8px; color: #94a3b8; text-decoration: none; font-size: 14px; margin-bottom: 2px; transition: all 0.2s; }
        .sidebar a:hover { background: #1e293b; color: #ffffff; }
        .sidebar a.active { background: #4f46e5; color: #ffffff; }
        .sidebar .section-label { font-size: 11px; color: #475569; text-transform: uppercase; letter-spacing: 0.1em; padding: 16px 16px 4px; font-weight: 600; }
        .main-content { flex: 1; overflow-x: hidden; }
        .topbar { background: #ffffff; border-bottom: 1px solid #e2e8f0; padding: 14px 24px; display: flex; align-items: center; gap: 16px; position: sticky; top: 0; z-index: 10; }
        .badge-red { background: #ef4444; color: white; font-size: 11px; padding: 1px 6px; border-radius: 999px; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
    </style>
</head>
<body>
<div style="display:flex; min-height:100vh;">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <!-- Logo -->
        <div style="padding: 20px 16px; border-bottom: 1px solid #1e293b; display:flex; align-items:center; gap:10px;">
            <div style="width:36px;height:36px;background:#4f46e5;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <i class="fa-solid fa-robot" style="color:white;font-size:16px;"></i>
            </div>
            <span style="color:white;font-weight:700;font-size:18px;">AI Nexus</span>
            <span style="color:#64748b;font-size:12px;margin-left:auto;">Admin</span>
        </div>

        <!-- Nav -->
        <div style="padding: 12px 8px;">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge-high" style="width:18px;"></i> Dashboard
            </a>

            <div class="section-label">Content</div>

            <a href="{{ route('admin.hero.index') }}" class="{{ request()->routeIs('admin.hero*') ? 'active' : '' }}">
                <i class="fa-solid fa-star" style="width:18px;"></i> Hero Section
            </a>
            <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services*') ? 'active' : '' }}">
                <i class="fa-solid fa-microchip" style="width:18px;"></i> Services
            </a>
            <a href="{{ route('admin.blog.index') }}" class="{{ request()->routeIs('admin.blog*') ? 'active' : '' }}">
                <i class="fa-solid fa-newspaper" style="width:18px;"></i> Blog Posts
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories*') ? 'active' : '' }}">
                <i class="fa-solid fa-folder" style="width:18px;"></i> Categories
            </a>
            <a href="{{ route('admin.tags.index') }}" class="{{ request()->routeIs('admin.tags*') ? 'active' : '' }}">
                <i class="fa-solid fa-tag" style="width:18px;"></i> Tags
            </a>
            <a href="{{ route('admin.team.index') }}" class="{{ request()->routeIs('admin.team*') ? 'active' : '' }}">
                <i class="fa-solid fa-users" style="width:18px;"></i> Team
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials*') ? 'active' : '' }}">
                <i class="fa-solid fa-quote-left" style="width:18px;"></i> Testimonials
            </a>

            <div class="section-label">CRM</div>

            <a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts*') ? 'active' : '' }}">
                <i class="fa-solid fa-envelope" style="width:18px;"></i> Contacts
                @php $unread = \App\Models\Contact::where('is_read',false)->count(); @endphp
                @if($unread > 0)
                    <span class="badge-red" style="margin-left:auto;">{{ $unread }}</span>
                @endif
            </a>
            <a href="{{ route('admin.subscribers.index') }}" class="{{ request()->routeIs('admin.subscribers*') ? 'active' : '' }}">
                <i class="fa-solid fa-bell" style="width:18px;"></i> Subscribers
            </a>

            <div class="section-label">System</div>

            <a href="{{ route('admin.settings.index') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                <i class="fa-solid fa-gear" style="width:18px;"></i> Settings
            </a>
            <a href="{{ route('home') }}" target="_blank">
                <i class="fa-solid fa-arrow-up-right-from-square" style="width:18px;"></i> View Website
            </a>
        </div>

        <!-- User -->
        <div style="position:absolute;bottom:0;left:0;right:0;padding:12px 16px;border-top:1px solid #1e293b;display:flex;align-items:center;gap:10px;">
            <div style="width:34px;height:34px;background:#4f46e5;border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:14px;">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div style="flex:1;min-width:0;">
                <div style="color:white;font-size:13px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->name ?? 'Admin' }}</div>
                <div style="color:#64748b;font-size:11px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ auth()->user()->email ?? '' }}</div>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" style="color:#64748b;background:none;border:none;cursor:pointer;font-size:16px;" title="Logout">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <h1 style="font-size:18px;font-weight:600;color:#1e293b;">@yield('page-title','Dashboard')</h1>
            <div style="margin-left:auto;font-size:13px;color:#94a3b8;">
                <i class="fa-regular fa-clock"></i> {{ now()->format('D, M d Y') }}
            </div>
        </div>

        <!-- Alerts -->
        <div style="padding: 16px 24px 0;">
            @if(session('success'))
                <div class="alert-success"><i class="fa-solid fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert-error"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert-error">
                    <strong>Please fix errors:</strong>
                    <ul style="margin-top:6px;padding-left:16px;">
                        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Content -->
        <div style="padding: 0 24px 40px;">
            @yield('content')
        </div>
    </div>

</div>
@stack('scripts')
</body>
</html>