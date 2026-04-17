<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Client Dashboard')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f7fafc; color: #1f2937; }
        .wrap { max-width: 1200px; margin: 24px auto; padding: 0 20px; }
        .header { display:flex; justify-content:space-between; align-items:center; padding: 16px 0; }
        .card { background:#fff; border:1px solid #e6edf3; border-radius:8px; padding:18px; box-shadow: 0 8px 20px rgba(15,23,42,.04); }
        .nav { display:flex; gap:12px; margin-bottom:16px; }
        .nav a { text-decoration:none; color:#2563eb; padding:8px 12px; border-radius:6px; }
        .nav a.active { background:#e6f0ff; }
        .form-group { margin-bottom:14px; }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input, select, textarea { width:100%; padding:10px 12px; border-radius:8px; border:1px solid #e2e8f0; }
        .button { background:#2563eb; color:#fff; padding:10px 14px; border-radius:8px; border:none; cursor:pointer; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="header">
            <h1>@yield('title', 'Client')</h1>
            <div>
                <a href="{{ url('/') }}">Home</a>
            </div>
        </div>

        <div class="nav">
            <a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('client.faqs.index') }}" class="{{ request()->routeIs('client.faqs*') ? 'active' : '' }}">FAQs</a>
            <a href="{{ route('client.gallery.index') }}" class="{{ request()->routeIs('client.gallery*') ? 'active' : '' }}">Clinic Visual Tour</a>
            <a href="{{ route('client.leads.index') }}" class="{{ request()->routeIs('client.leads*') ? 'active' : '' }}">Leads</a>
        </div>

        <div class="card">
            @if(session('success'))
                <div style="background:#ecfdf5;padding:12px;border-radius:8px;margin-bottom:12px;color:#166534">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>