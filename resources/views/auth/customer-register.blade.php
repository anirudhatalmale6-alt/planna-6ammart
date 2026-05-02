<!DOCTYPE html>
<html dir="{{ $site_direction }}" lang="{{ $locale }}" class="{{ $site_direction === 'rtl' ? 'active' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Customer Account</title>
    <link rel="shortcut icon" href="{{ asset('public/favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/admin') }}/css/vendor.min.css">
    <link rel="stylesheet" href="{{ asset('public/assets/admin') }}/vendor/icon-set/style.css">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/theme.minc619.css?v=1.0') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/admin') }}/css/toastr.css">
</head>
<body>
<main id="content" role="main" class="main">
    <div class="auth-wrapper">
        <div class="auth-wrapper-left">
            <div class="auth-left-cont">
                @php($store_logo = \App\Models\BusinessSetting::where(['key' => 'logo'])->first())
                <img class="onerror-image" data-onerror-image="{{ asset('/public/assets/admin/img/favicon.png') }}"
                     src="{{ \App\CentralLogics\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public', 'favicon') }}" alt="public/img">
                <h2 class="title">Create <span class="d-block">your customer account</span> <strong class="text--039D55">for planner and vendor reviews.</strong></h2>
            </div>
        </div>
        <div class="auth-wrapper-right">
            <label class="badge badge-soft-success __login-badge">
                {{ translate('messages.software_version') }} : {{ env('SOFTWARE_VERSION') }}
            </label>

            <div class="auth-wrapper-form">
                <div class="d-sm-none flex-grow-1 mb-2">
                    <img class="w-50px img-fluid onerror-image" data-onerror-image="{{ asset('/public/assets/admin/img/favicon.png') }}"
                         src="{{ \App\CentralLogics\Helpers::get_full_url('business', $store_logo?->value ?? '', $store_logo?->storage[0]?->value ?? 'public', 'favicon') }}" alt="public/img">
                </div>
                <form action="{{ route('customer.register.store') }}" method="post">
                    @csrf
                    <input type="hidden" name="redirect_to" value="{{ $redirect_to ?? '' }}">
                    <div class="auth-header">
                        <div class="mb-5">
                            <h2 class="title">Customer Registration</h2>
                            <div>Create an account to leave planner and vendor reviews from the marketplace.</div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="customerName">Full name</label>
                        <input type="text" class="form-control form-control-lg" id="customerName" name="name" value="{{ old('name') }}" placeholder="Your full name" required>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="customerEmail">Email</label>
                        <input type="email" class="form-control form-control-lg" id="customerEmail" name="email" value="{{ old('email') }}" placeholder="email@address.com">
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="customerPhone">Phone</label>
                        <input type="text" class="form-control form-control-lg" id="customerPhone" name="phone" value="{{ old('phone') }}" placeholder="08000000000" required>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="customerPassword">Password</label>
                        <input type="password" class="form-control form-control-lg" id="customerPassword" name="password" placeholder="8+ characters required" required>
                    </div>

                    <div class="form-group">
                        <label class="input-label" for="customerPasswordConfirmation">Confirm password</label>
                        <input type="password" class="form-control form-control-lg" id="customerPasswordConfirmation" name="password_confirmation" placeholder="Repeat your password" required>
                    </div>

                    <button type="submit" class="btn btn-lg btn-block btn--primary mt-3">Create account</button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('customer.login', ['redirect_to' => $redirect_to ?? request('redirect_to')]) }}" class="text-primary">Already have an account? Sign in</a>
                </div>
                <div class="text-center mt-3 text-muted small">
                    After signing up, you will return to the marketplace page you came from.
                </div>
            </div>
        </div>
    </div>
</main>

<script src="{{ asset('public/assets/admin') }}/js/vendor.min.js"></script>
<script src="{{ asset('public/assets/admin') }}/js/theme.min.js"></script>
<script src="{{ asset('public/assets/admin') }}/js/toastr.js"></script>
{!! Toastr::message() !!}

@if ($errors->any())
    <script>
        "use strict";
        @foreach($errors->all() as $error)
        toastr.error('{{ $error }}', Error, {
            CloseButton: true,
            ProgressBar: true
        });
        @endforeach
    </script>
@endif

<script>
    "use strict";
    $(document).ready(function() {
        $('.onerror-image').on('error', function() {
            let img = $(this).data('onerror-image');
            $(this).attr('src', img);
        });
    });
</script>
</body>
</html>