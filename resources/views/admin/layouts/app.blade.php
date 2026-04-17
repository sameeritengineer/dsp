<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Admin Panel')</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f5f7fb; color: #1f2937; }
        .layout { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: #0f172a; color: #e2e8f0; padding: 24px 0; }
        .brand { margin: 0 24px 24px; font-size: 20px; font-weight: 700; letter-spacing: 1px; }
        .nav-link { display: block; color: #cbd5e1; text-decoration: none; padding: 12px 24px; border-left: 4px solid transparent; margin-bottom: 4px; }
        .nav-link.active, .nav-link:hover { color: #fff; background: rgba(148,163,184,.12); border-left-color: #3b82f6; }
        .main { flex: 1; }
        .topbar { background: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; }
        .content { padding: 24px; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 20px; box-shadow: 0 8px 24px rgba(15,23,42,.04); }
        .grid { display: grid; gap: 18px; grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; font-weight: 600; }
        .button, .button-secondary { display: inline-block; text-decoration: none; padding: 10px 16px; border-radius: 8px; font-weight: 600; }
        .button { background: #2563eb; color: #fff; }
        .button-secondary { background: #f8fafc; color: #1f2937; border: 1px solid #cbd5e1; }
        .form-group { margin-bottom: 16px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; }
        input, select, textarea { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #cbd5e1; background: #fff; }
        textarea { min-height: 120px; }
        .alert { border-radius: 10px; padding: 14px 16px; margin-bottom: 18px; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #166534; }
        .alert-error { background: #fee2e2; border: 1px solid #fecaca; color: #991b1b; }
        .topbar form { margin: 0; }
        .topbar button { background: transparent; border: 1px solid #cbd5e1; padding: 8px 14px; border-radius: 10px; color: #0f172a; cursor: pointer; }
        .tag { display: inline-flex; align-items: center; gap: 6px; background: #eef2ff; color: #3730a3; padding: 5px 10px; border-radius: 999px; font-size: 13px; }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">AI Chat Admin</div>
        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients*') ? 'active' : '' }}">Clients</a>
        <a href="{{ route('admin.clients.index') }}" class="nav-link {{ request()->routeIs('admin.clients.faqs*') ? 'active' : '' }}">FAQs</a>
        <a href="{{ route('admin.leads.index') }}" class="nav-link {{ request()->routeIs('admin.leads*') ? 'active' : '' }}">Leads</a>
        <a href="{{ route('admin.payments.index') }}" class="nav-link {{ request()->routeIs('admin.payments.index', 'admin.payments.create', 'admin.payments.edit', 'admin.payments.show', 'admin.payments.destroy', 'admin.payments.update', 'admin.payments.client-payments') ? 'active' : '' }}">Revenue</a>
        <a href="{{ route('admin.payments.analytics') }}" class="nav-link {{ request()->routeIs('admin.payments.analytics') ? 'active' : '' }}">Analytics</a>    </aside>

    <div class="main">
        <div class="topbar">
            <div>{{ $title ?? 'Admin Panel' }}</div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
