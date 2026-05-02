<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/theme.minc619.css?v=1.0')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/style.css')}}">
    <style>
        body { background: #f6f8fb; }
        .planner-shell { min-height: 100vh; display: flex; }
        .planner-sidebar { width: 280px; background: linear-gradient(180deg, #103a52 0%, #0f2330 100%); color: #fff; padding: 32px 24px; }
        .planner-brand { font-size: 24px; font-weight: 700; margin-bottom: 32px; }
        .planner-brand span { color: #77e3c8; }
        .planner-nav-link { display: block; padding: 12px 14px; border-radius: 12px; color: #e4eef3; text-decoration: none; background: rgba(255,255,255,0.06); }
        .planner-main { flex: 1; padding: 32px; }
        .planner-topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .planner-card { border: 0; border-radius: 20px; box-shadow: 0 20px 45px rgba(16, 58, 82, 0.08); }
    </style>
    @stack('css_or_js')
</head>
<body>
    <div class="planner-shell">
        <aside class="planner-sidebar">
            <div class="planner-brand">Plan<span>na</span> Planner</div>
            <div class="mb-4 text-white-50">Planner workspace</div>
            <nav class="d-grid gap-2">
                <a class="planner-nav-link mb-2" href="{{ route('planner.dashboard') }}">{{ translate('messages.dashboard') }}</a>
                <a class="planner-nav-link mb-2" href="{{ route('planner.clients.index') }}">Clients</a>
                <a class="planner-nav-link mb-2" href="{{ route('planner.events.index') }}">Events</a>
                <a class="planner-nav-link mb-2" href="{{ route('planner.reports.index') }}">Reports</a>
                <a class="planner-nav-link" href="{{ route('planner.profile.settings') }}">Profile settings</a>
            </nav>
            <div class="mt-4 pt-4 border-top border-white-50">
                <div class="small text-white-50">{{ translate('messages.logged_in_as') }}</div>
                <div class="font-weight-semibold">{{ auth('planner')->user()?->f_name }} {{ auth('planner')->user()?->l_name }}</div>
                <a class="btn btn-light btn-sm mt-3" href="{{ route('logout') }}">{{ translate('messages.logout') }}</a>
            </div>
        </aside>
        <main class="planner-main">
            @yield('content')
        </main>
    </div>
</body>
</html>