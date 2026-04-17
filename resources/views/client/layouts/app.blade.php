<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Client Dashboard</title>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Segoe UI', 'Tahoma', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            900: '#0f172a',
                            800: '#1e293b',
                            700: '#334155',
                        },
                    },
                },
            },
        };
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

        :root {
            --bg: #f4f7fb;
            --bg-accent: #e9f2ff;
            --surface: #ffffff;
            --surface-soft: #f8fbff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #dbe7f3;
            --primary: #0f766e;
            --primary-strong: #115e59;
            --success: #047857;
            --danger: #b91c1c;
            --shadow-lg: 0 18px 48px rgba(15, 23, 42, 0.08);
            --shadow-md: 0 10px 24px rgba(15, 23, 42, 0.07);
            --sidebar-width: 280px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, sans-serif;
            background:
                radial-gradient(circle at 12% 8%, rgba(15, 118, 110, 0.09), transparent 26%),
                radial-gradient(circle at 90% 20%, rgba(14, 165, 233, 0.08), transparent 22%),
                var(--bg);
            color: var(--text);
            line-height: 1.45;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #111827 60%, #0f172a 100%);
            color: #f8fafc;
            padding: 24px 18px;
            overflow-y: auto;
            z-index: 1000;
            border-right: 1px solid rgba(148, 163, 184, 0.15);
        }

        .sidebar-brand {
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            padding: 0 8px;
        }

        .sidebar-brand svg {
            width: 32px;
            height: 32px;
            margin-right: 10px;
            color: #2dd4bf;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-menu li {
            margin-bottom: 0;
        }

        .sidebar-menu a {
            color: rgba(226, 232, 240, 0.82);
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 11px 12px;
            border-radius: 10px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
            font-size: 14px;
            font-weight: 600;
        }

        .sidebar-menu a:hover {
            color: #ffffff;
            background: rgba(45, 212, 191, 0.1);
            border-color: rgba(45, 212, 191, 0.25);
            transform: translateX(2px);
        }

        .sidebar-menu a.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(15, 118, 110, 0.35), rgba(56, 189, 248, 0.2));
            border-color: rgba(45, 212, 191, 0.4);
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.08);
        }

        .sidebar-menu svg {
            width: 18px;
            height: 18px;
            margin-right: 10px;
            stroke-width: 2;
        }

        .sidebar-bottom {
            border-top: 1px solid rgba(148, 163, 184, 0.22);
            padding-top: 18px;
            margin-top: 24px;
        }

        .logout-button {
            width: 100%;
            text-align: left;
            background: rgba(15, 23, 42, 0.3);
            border: 1px solid rgba(248, 250, 252, 0.14);
            cursor: pointer;
            color: rgba(226, 232, 240, 0.95);
            padding: 12px;
            border-radius: 10px;
            font: inherit;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            transition: 0.2s ease;
        }

        .logout-button:hover {
            color: #fff;
            border-color: rgba(45, 212, 191, 0.45);
            background: rgba(15, 118, 110, 0.15);
        }

        .logout-button svg {
            width: 18px;
            height: 18px;
            margin-right: 10px;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 26px;
            min-height: 100vh;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            padding: 16px 18px;
            border-radius: 14px;
            box-shadow: var(--shadow-md);
        }

        .header h1 {
            font-size: 22px;
            color: var(--text);
            letter-spacing: -0.02em;
        }

        .mobile-menu-button {
            display: none;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
            width: 38px;
            height: 38px;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin-right: 10px;
        }

        .header-title-wrap {
            display: flex;
            align-items: center;
        }

        .user-info {
            text-align: right;
            font-size: 13px;
            color: var(--muted);
        }

        .user-info .name {
            font-weight: 700;
            color: var(--text);
            font-size: 14px;
        }

        .user-info .email {
            color: #64748b;
            font-size: 12px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 14px;
            border: 1px solid transparent;
            box-shadow: var(--shadow-md);
        }

        .alert-success {
            background: #ecfdf5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .alert-error {
            background: #fef2f2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .card,
        .container > .bg-white,
        .container > .bg-gray-50 {
            background: var(--surface);
            border-radius: 14px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }

        .container {
            max-width: 1200px;
        }

        .container .bg-white,
        .container .bg-gray-50,
        .container .bg-slate-50,
        .container .bg-slate-100 {
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: var(--shadow-md);
        }

        .container .rounded,
        .container .rounded-lg,
        .container .rounded-xl,
        .container .rounded-2xl {
            border-radius: 12px;
        }

        .container .shadow,
        .container .shadow-sm,
        .container .shadow-md,
        .container .shadow-lg {
            box-shadow: var(--shadow-md);
        }

        .card {
            padding: 22px;
            margin-bottom: 22px;
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 14px;
            color: var(--text);
            letter-spacing: -0.02em;
        }

        .card h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: var(--text);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14px;
            background: transparent;
        }

        table th {
            background: #f8fafc;
            padding: 12px 14px;
            text-align: left;
            font-weight: 700;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
        }

        table td {
            padding: 13px 14px;
            border-bottom: 1px solid #eef2f7;
            color: #1e293b;
        }

        table tbody tr {
            transition: 0.15s ease;
        }

        table tbody tr:hover {
            background: #f8fbff;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            background: #ecfeff;
            color: #155e75;
            padding: 5px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-weight: 600;
            font-size: 13px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 14px;
            color: #0f172a;
            font-family: inherit;
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 110px;
        }

        button,
        .button,
        .btn,
        a.button,
        a.btn {
            border-radius: 10px;
            border: 1px solid transparent;
            font-weight: 700;
            letter-spacing: 0.01em;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: linear-gradient(145deg, #ffffff, #f8fbff);
            border: 1px solid #dbeafe;
            padding: 20px;
            border-radius: 14px;
            box-shadow: var(--shadow-md);
        }

        .stat-label {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.03em;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 998;
            backdrop-filter: blur(2px);
        }

        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-105%);
                transition: transform 0.25s ease;
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .mobile-overlay.active {
                display: block;
            }

            .main-content {
                margin-left: 0;
                padding: 18px;
            }

            .mobile-menu-button {
                display: inline-flex;
            }

            .header {
                align-items: flex-start;
            }

            .header h1 {
                font-size: 20px;
            }

            .user-info {
                text-align: left;
            }
        }

        @media (max-width: 640px) {
            .header {
                flex-direction: column;
                gap: 10px;
            }

            .stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    @php
        $sidebarClient = Auth::guard('client')->user();
    @endphp

    <div id="mobile-overlay" class="mobile-overlay"></div>

    <div id="client-sidebar" class="sidebar">
        <div class="sidebar-brand">
            @if(optional($sidebarClient->clientSetting)->logo_header)
                <img src="{{ asset('storage/' . optional($sidebarClient->clientSetting)->logo_header) }}" alt="Client logo" style="height: 34px; width: auto; max-width: 190px; object-fit: contain; border-radius: 6px;">
            @else
                {{ $sidebarClient->business_name ?? $sidebarClient->name ?? 'Client Dashboard' }}
            @endif
        </div>

        <ul class="sidebar-menu">
            <li><a href="{{ route('client.dashboard') }}" class="{{ request()->routeIs('client.dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9 22 9 12 15 12 15 22"/>
                </svg>
                Dashboard
            </a></li>

            <li><a href="{{ route('client.faqs.index') }}" class="{{ request()->routeIs('client.faqs.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 16v-4m0-4h.01"/>
                </svg>
                FAQs
            </a></li>

            <li><a href="{{ route('client.testimonials.index') }}" class="{{ request()->routeIs('client.testimonials*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h11"/>
                    <path d="M7 10l5 4 5-4"/>
                </svg>
                Testimonials
            </a></li>

            <li><a href="{{ route('client.team_members.index') }}" class="{{ request()->routeIs('client.team_members*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                </svg>
                Team Members
            </a></li>

            <li><a href="{{ route('client.leads.index') }}" class="{{ request()->routeIs('client.leads.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87m-4-12a4 4 0 0 1 0 7.75"/>
                </svg>
                Leads
            </a></li>

            @if(Auth::guard('client')->check() && (Auth::guard('client')->user()->niche === 'doctor' || Auth::guard('client')->user()->isAdmin()))
                <li style="margin-top: 12px;"><a href="{{ route('client.doctor.profile.edit') }}" class="{{ request()->routeIs('client.doctor.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M5.5 21a6.5 6.5 0 0 1 13 0"/>
                    </svg>
                    Doctor Profile
                </a></li>

                <li><a href="{{ route('client.doctor.services.index') }}" class="{{ request()->routeIs('client.doctor.services*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12h18"/>
                        <path d="M3 6h18"/>
                        <path d="M3 18h18"/>
                    </svg>
                    Services
                </a></li>

                <li><a href="{{ route('client.doctor.timings.index') }}" class="{{ request()->routeIs('client.doctor.timings*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4"/>
                    </svg>
                    Timings
                </a></li>

                <li><a href="{{ route('client.doctor.template-settings.edit') }}" class="{{ request()->routeIs('client.doctor.template-settings.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 7h16"/>
                        <path d="M4 12h16"/>
                        <path d="M4 17h10"/>
                    </svg>
                    Template Settings
                </a></li>

                <li><a href="{{ route('client.doctor.appointments.index') }}" class="{{ request()->routeIs('client.doctor.appointments*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10h-6"/>
                        <path d="M3 10h6"/>
                    </svg>
                    Appointments
                </a></li>
            @endif

            @if(Auth::guard('client')->user()->isAdmin())
                <li style="margin-top: 20px; border-top: 1px solid rgba(255, 255, 255, 0.1); padding-top: 10px;">
                    <span style="color: rgba(255, 255, 255, 0.5); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; padding: 12px 15px; display: block;">Admin</span>
                </li>

                <li><a href="{{ route('client.admin.payments.index') }}" class="{{ request()->routeIs('client.admin.payments.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v20m10-10H2"/>
                    </svg>
                    Revenue
                </a></li>

                <li><a href="{{ route('client.admin.payments.analytics') }}" class="{{ request()->routeIs('client.admin.payments.analytics') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="17" x2="12" y2="23"/>
                        <polyline points="18 8 12 17 6 8"/>
                        <line x1="6" y1="4" x2="18" y2="4"/>
                    </svg>
                    Analytics
                </a></li>
            @endif

            <li><a href="{{ route('client.settings.edit') }}" class="{{ request()->routeIs('client.settings.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="1"/>
                    <path d="M12 1v6m0 6v6M4.22 4.22l4.24 4.25m2.98 2.98l4.24 4.24M1 12h6m6 0h6m-4.22 7.78l-4.24-4.25m-2.98-2.98l-4.24-4.24"/>
                </svg>
                Settings
            </a></li>
            <li><a href="{{ route('client.choose_us.edit') }}" class="{{ request()->routeIs('client.choose_us.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 7h18M3 12h18M3 17h18" />
                </svg>
                Choose Us
            </a></li>
        </ul>

        <div class="sidebar-bottom">
            <form action="{{ route('client.logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="logout-button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4m7 14l5-5m0 0l-5-5m5 5H9"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="header">
            <div class="header-title-wrap">
                <button id="mobile-menu-button" class="mobile-menu-button" type="button" aria-label="Open menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18">
                        <path d="M3 6h18M3 12h18M3 18h18"/>
                    </svg>
                </button>
                <h1>@yield('title')</h1>
            </div>
            <div class="user-info">
                <div class="name">{{ Auth::guard('client')->user()->business_name ?? Auth::guard('client')->user()->name }}</div>
                <div class="email">{{ Auth::guard('client')->user()->email }}</div>
            </div>
        </div>

        @if ($message = session('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        @if ($message = session('error'))
            <div class="alert alert-error">
                {{ $message }}
            </div>
        @endif

        @yield('content')
    </div>

    <script>
        (function () {
            const menuButton = document.getElementById('mobile-menu-button');
            const sidebar = document.getElementById('client-sidebar');
            const overlay = document.getElementById('mobile-overlay');

            if (!menuButton || !sidebar || !overlay) {
                return;
            }

            const closeSidebar = () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            };

            menuButton.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });

            overlay.addEventListener('click', closeSidebar);

            window.addEventListener('resize', () => {
                if (window.innerWidth > 1024) {
                    closeSidebar();
                }
            });
        })();
    </script>
</body>
</html>
