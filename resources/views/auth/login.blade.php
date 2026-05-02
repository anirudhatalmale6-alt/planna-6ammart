<!DOCTYPE html>
<?php $log_email_succ = session()->get('log_email_succ'); ?>
<html dir="{{ $site_direction }}" lang="{{ $locale }}" class="{{ $site_direction === 'rtl'?'active':'' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ translate('messages.login') }}</title>
    <link rel="shortcut icon" href="{{ asset('public/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin') }}/css/toastr.css">
    <style>
        :root { --brand: #039D55; --brand-dark: #028a4a; }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; margin: 0; min-height: 100vh; }
        .login-page { display: flex; min-height: 100vh; }
        .login-left { flex: 1; display: none; position: relative; background: linear-gradient(135deg, rgba(3,157,85,0.9), rgba(2,138,74,0.95)), url('{{ asset('public/assets/landing/img/main-banner.svg') }}') center/cover; }
        .login-left-content { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: center; padding: 60px; color: #fff; }
        .login-left-content h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; line-height: 1.2; }
        .login-left-content p { font-size: 1.1rem; opacity: 0.9; max-width: 400px; }
        .login-right { flex: 1; display: flex; align-items: center; justify-content: center; padding: 24px; }
        .login-card { background: #fff; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.08); width: 100%; max-width: 440px; padding: 40px 32px; }
        .login-logo { width: 56px; height: 56px; object-fit: contain; margin-bottom: 20px; }
        .login-title { font-size: 1.5rem; font-weight: 700; color: #111827; margin-bottom: 4px; }
        .login-subtitle { font-size: 0.875rem; color: #6b7280; margin-bottom: 28px; }
        .form-control-lg { height: 52px; border-radius: 12px; border: 1.5px solid #e5e7eb; font-size: 0.9375rem; padding: 0 16px; transition: all 0.2s; }
        .form-control-lg:focus { border-color: var(--brand); box-shadow: 0 0 0 3px rgba(3,157,85,0.1); }
        .input-label { font-size: 0.8125rem; font-weight: 600; color: #374151; margin-bottom: 6px; display: block; }
        .btn-login { height: 52px; border-radius: 12px; background: linear-gradient(135deg, var(--brand), var(--brand-dark)); border: none; color: #fff; font-weight: 600; font-size: 1rem; width: 100%; transition: transform 0.2s, box-shadow 0.2s; }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(3,157,85,0.3); }
        .social-btn { height: 48px; border-radius: 12px; border: 1.5px solid #e5e7eb; background: #fff; display: flex; align-items: center; justify-content: center; gap: 10px; font-weight: 500; font-size: 0.9375rem; color: #374151; width: 100%; transition: all 0.2s; cursor: pointer; }
        .social-btn:hover { background: #f9fafb; border-color: #d1d5db; }
        .divider { display: flex; align-items: center; gap: 12px; margin: 24px 0; color: #9ca3af; font-size: 0.8125rem; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e5e7eb; }
        .role-badge { display: inline-block; padding: 4px 12px; border-radius: 20px; background: rgba(3,157,85,0.1); color: var(--brand); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        .forgot-link { font-size: 0.8125rem; color: var(--brand); font-weight: 500; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; }
        .register-link { text-align: center; margin-top: 20px; font-size: 0.875rem; color: #6b7280; }
        .register-link a { color: var(--brand); font-weight: 600; text-decoration: none; }
        .register-link a:hover { text-decoration: underline; }
        @media (min-width: 992px) { .login-left { display: flex; } }
        @media (max-width: 576px) { .login-card { padding: 28px 20px; border-radius: 16px; } }
    </style>
</head>
<body>

@php
    $socialLoginServices = \App\CentralLogics\Helpers::get_business_settings('social_login') ?? [];
    $googleService = null;
    $facebookService = null;
    foreach ($socialLoginServices as $service) {
        if ($service['login_medium'] === 'google') $googleService = $service;
        if ($service['login_medium'] === 'facebook') $facebookService = $service;
    }
    $hasGoogle = $googleService && !empty($googleService['client_id']) && !empty($googleService['status']);
    $hasFacebook = $facebookService && !empty($facebookService['client_id']) && !empty($facebookService['status']);
    $roleLabel = $role === 'customer' ? 'Customer' : ($role === 'planner' ? 'Planner' : ($role === 'vendor' ? 'Vendor' : ($role === 'admin' ? 'Admin' : ucfirst($role))));
@endphp

<div class="login-page">
    <div class="login-left">
        <div class="login-left-content">
            @php($store_logo = \App\Models\BusinessSetting::where(['key' => 'logo'])->first())
            <img class="onerror-image mb-4" style="width:80px; filter: brightness(0) invert(1);"
                data-onerror-image="{{ asset('/public/assets/admin/img/favicon.png') }}"
                src="{{ \App\CentralLogics\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public','favicon') }}"
                alt="logo">
            <h1>Your All Service<br>in One Place</h1>
            <p>Sign in to manage events, discover vendors, book planners, and grow your business.</p>
        </div>
    </div>

    <div class="login-right">
        <div class="login-card">
            <div class="d-lg-none mb-3">
                <img class="onerror-image login-logo"
                    data-onerror-image="{{ asset('/public/assets/admin/img/favicon.png') }}"
                    src="{{ \App\CentralLogics\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public','favicon') }}"
                    alt="logo">
            </div>

            <span class="role-badge">{{ $roleLabel }} Portal</span>
            <h2 class="login-title">Welcome back</h2>
            <p class="login-subtitle">Sign in to your {{ $roleLabel }} account</p>

            {{-- Social Login --}}
            @if($hasGoogle || $hasFacebook)
                <div class="d-flex flex-column gap-2">
                    @if($hasGoogle)
                        <div id="google-login-btn" class="w-100"></div>
                    @endif
                    @if($hasFacebook)
                        <button type="button" class="social-btn" id="facebook-login-btn">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            Continue with Facebook
                        </button>
                    @endif
                </div>
                <div class="divider">or sign in with email</div>
            @endif

            <form action="{{ route('login_post') }}" method="post" id="login-form">
                @csrf
                <input type="hidden" name="role" value="{{ $role ?? null }}">
                <input type="hidden" name="redirect_to" value="{{ $redirect_to ?? '' }}">

                <div class="mb-3">
                    <label class="input-label" for="email">Email address</label>
                    <input type="email" class="form-control form-control-lg" name="email" id="email"
                        placeholder="you@example.com" value="{{ $email ?? '' }}" required>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="input-label mb-0" for="password">Password</label>
                        @if(in_array($role, ['admin', 'vendor', 'customer']))
                            <span class="forgot-link" style="cursor:pointer;" data-toggle="modal" data-target="#{{ $role === 'customer' ? 'forgetPassModalCustomer' : ($role === 'vendor' ? 'forgetPassModal1' : 'forgetPassModal') }}">Forgot?</span>
                        @endif
                    </div>
                    <div class="input-group">
                        <input type="password" class="form-control form-control-lg" style="border-right:0;"
                            name="password" id="password" placeholder="Enter your password" required>
                        <span class="input-group-text bg-white" style="border-left:0; border-radius:0 12px 12px 0; cursor:pointer;" onclick="togglePassword()">
                            <svg id="eye-icon" width="18" height="18" fill="none" stroke="#9ca3af" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </span>
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" {{ $password ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember" style="font-size: 0.875rem; color: #6b7280;">Remember me</label>
                </div>

                <button type="submit" class="btn-login">{{ translate('messages.login') }}</button>
            </form>

            @if(isset($role) && $role === 'planner')
                <div class="register-link">Don't have an account? <a href="{{ route('planner.register') }}">Create planner account</a></div>
            @elseif(isset($role) && $role === 'customer')
                <div class="register-link">Don't have an account? <a href="{{ route('customer.register', ['redirect_to' => $redirect_to ?? request('redirect_to')]) }}">Sign up</a></div>
            @endif

            @if(env('APP_MODE') == 'demo' && isset($role) && in_array($role, ['admin', 'vendor']))
                <div class="mt-3 p-3 rounded-3" style="background: #f3f4f6; font-size: 0.8125rem;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            @if($role == 'admin')
                                <div><strong>Email:</strong> admin@admin.com</div>
                                <div><strong>Password:</strong> 12345678</div>
                            @else
                                <div><strong>Email:</strong> test.restaurant@gmail.com</div>
                                <div><strong>Password:</strong> 12345678</div>
                            @endif
                        </div>
                        <button class="btn btn-sm btn-outline-secondary copy-creds"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Forgot Password Modals --}}
<div class="modal fade" id="forgetPassModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4">
    <div class="modal-header border-0"><h5 class="modal-title fw-bold">Reset Password</h5><button type="button" class="btn-close" data-dismiss="modal"></button></div>
    <div class="modal-body pt-0">
        <p class="text-muted small">A reset link will be sent to your registered admin email.</p>
        <a href="{{ route('reset-password') }}" class="btn btn-login">Send Reset Link</a>
    </div>
</div></div></div>

<div class="modal fade" id="forgetPassModalCustomer" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4">
    <div class="modal-header border-0"><h5 class="modal-title fw-bold">Reset Password</h5><button type="button" class="btn-close" data-dismiss="modal"></button></div>
    <div class="modal-body pt-0">
        <form action="{{ route('customer-reset-password') }}" method="post">@csrf
            <input type="email" name="email" class="form-control form-control-lg mb-3" placeholder="Your registered email" required>
            <button type="submit" class="btn btn-login">Send Reset Link</button>
        </form>
    </div>
</div></div></div>

<div class="modal fade" id="forgetPassModal1" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4">
    <div class="modal-header border-0"><h5 class="modal-title fw-bold">Reset Password</h5><button type="button" class="btn-close" data-dismiss="modal"></button></div>
    <div class="modal-body pt-0">
        <form action="{{ route('vendor-reset-password') }}" method="post">@csrf
            <input type="email" name="email" class="form-control form-control-lg mb-3" placeholder="Your registered email" required>
            <button type="submit" class="btn btn-login">Send Reset Link</button>
        </form>
    </div>
</div></div></div>

<script src="{{ asset('public/assets/admin/js/vendor.min.js') }}"></script>
<script src="{{ asset('public/assets/admin/js/theme.min.js') }}"></script>
<script src="{{ asset('public/assets/admin/js/toastr.js') }}"></script>
{!! Toastr::message() !!}

@if ($errors->any())
    <script>
        @foreach($errors->all() as $error)
            toastr.error('{{ translate($error) }}', 'Error', { CloseButton: true, ProgressBar: true });
        @endforeach
    </script>
@endif

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    @if(env('APP_MODE')=='demo')
    document.querySelector('.copy-creds')?.addEventListener('click', function() {
        @if($role == 'admin')
            document.getElementById('email').value = 'admin@admin.com';
            document.getElementById('password').value = '12345678';
        @else
            document.getElementById('email').value = 'test.restaurant@gmail.com';
            document.getElementById('password').value = '12345678';
        @endif
        toastr.success('Credentials copied!', 'Success', { CloseButton: true, ProgressBar: true });
    });
    @endif

    @if($hasGoogle)
    window.handleGoogleLogin = function(response) {
        const payload = JSON.parse(atob(response.credential.split('.')[1]));
        sendSocialAuth({ medium: 'google', token: response.credential, unique_id: payload.sub, email: payload.email });
    };
    @endif

    @if($hasFacebook)
    window.fbAsyncInit = function() {
        FB.init({ appId: '{{ $facebookService['client_id'] }}', cookie: true, xfbml: false, version: 'v19.0' });
    };
    document.getElementById('facebook-login-btn')?.addEventListener('click', function() {
        FB.login(function(res) {
            if (!res.authResponse) return toastr.error('Facebook sign-in cancelled.');
            FB.api('/me', {fields: 'id,name,email'}, function(profile) {
                sendSocialAuth({ medium: 'facebook', token: res.authResponse.accessToken, unique_id: profile.id, email: profile.email });
            });
        }, {scope: 'email,public_profile'});
    });
    @endif

    function sendSocialAuth(payload) {
        const role = '{{ $role }}';
        const isPlanner = role === 'planner';
        const url = isPlanner ? '{{ route('planner.social.prepare') }}' : '/customer/social/prepare';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ ...payload, intent: 'login' })
        })
        .then(r => r.json())
        .then(data => {
            if (data.redirect_url) window.location.href = data.redirect_url;
            else if (data.message) toastr.error(data.message);
            else toastr.error('Social sign-in failed.');
        })
        .catch(() => toastr.error('Network error. Please try again.'));
    }
</script>

@if($hasGoogle)
    <script src="https://accounts.google.com/gsi/client" async defer onload="google.accounts.id.initialize({client_id:'{{ $googleService['client_id'] }}',callback:handleGoogleLogin});google.accounts.id.renderButton(document.getElementById('google-login-btn'),{theme:'outline',size:'large',width:'100%',shape:'pill'});"></script>
@endif
@if($hasFacebook)
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
@endif

@if(isset($recaptcha) && $recaptcha['status'] == 1)
<script src="https://www.google.com/recaptcha/api.js?render={{$recaptcha['site_key']}}"></script>
@endif

</body>
</html>
