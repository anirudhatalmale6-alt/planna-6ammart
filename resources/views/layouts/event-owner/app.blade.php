<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/theme.minc619.css?v=1.0')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/style.css')}}">
    <style>
        body { background: #f7f4ee; color: #18323f; }
        .owner-shell { max-width: 1180px; margin: 0 auto; padding: 32px 16px 48px; }
        .owner-hero { background: linear-gradient(135deg, #18323f 0%, #2a5568 55%, #77bfa3 100%); color: #fff; border-radius: 24px; padding: 28px 32px; margin-bottom: 24px; }
        .owner-card { border: 0; border-radius: 20px; box-shadow: 0 18px 40px rgba(24, 50, 63, 0.08); }
        .metric-pill { background: rgba(255,255,255,0.15); border-radius: 999px; padding: 8px 14px; display: inline-block; margin-right: 8px; margin-bottom: 8px; }
        .progress { height: 10px; border-radius: 999px; }
    </style>
    @stack('css_or_js')
</head>
<body>
    <div class="owner-shell">
        @yield('content')
    </div>
</body>
</html>