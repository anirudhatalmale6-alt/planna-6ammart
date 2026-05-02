<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Planner Registration</title>
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/theme.minc619.css?v=1.0')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/toastr.css')}}">
</head>
<body class="bg-light">
@php($socialLoginEnabled = (bool) \App\CentralLogics\Helpers::get_business_settings('social_login_status'))
@php($socialLoginServices = \App\CentralLogics\Helpers::get_business_settings('social_login') ?? [])
@php($googleService = null)
@php($facebookService = null)
@foreach($socialLoginServices as $service)
    @php($googleService = $service['login_medium'] === 'google' ? $service : $googleService)
    @php($facebookService = $service['login_medium'] === 'facebook' ? $service : $facebookService)
@endforeach

    <main class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4 p-lg-5">
                        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
                            <div>
                                <h1 class="h3 mb-1">Create planner account</h1>
                                <p class="text-muted mb-0">Start with manual signup or continue with a configured social provider.</p>
                            </div>
                            <a href="{{ route('login', [\App\CentralLogics\Helpers::get_login_url('planner_login_url')]) }}" class="btn btn--reset">Back to planner login</a>
                        </div>

                        @if($socialContext)
                            <div class="alert alert-soft-primary mb-4">
                                Social account verified for <strong>{{ $socialContext['email'] }}</strong>. Add a phone number to finish signup.
                            </div>
                            <form id="planner-social-register-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">First name</label>
                                        <input type="text" class="form-control" value="{{ $socialContext['f_name'] }}" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Last name</label>
                                        <input type="text" class="form-control" value="{{ $socialContext['l_name'] }}" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email</label>
                                        <input type="email" class="form-control" value="{{ $socialContext['email'] }}" disabled>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Company name</label>
                                        <input type="text" class="form-control" name="company_name" placeholder="Optional company or brand name">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Phone number</label>
                                        <input type="text" class="form-control" name="phone" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn--primary btn-block mt-4">Complete social signup</button>
                            </form>
                            <hr class="my-4">
                        @endif

                        <form method="post" action="{{ route('planner.register.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">First name</label>
                                    <input type="text" name="f_name" class="form-control" value="{{ old('f_name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Last name</label>
                                    <input type="text" name="l_name" class="form-control" value="{{ old('l_name') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Company name</label>
                                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone number</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Confirm password</label>
                                    <input type="password" name="password_confirmation" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn--primary btn-block mt-4">Create planner account</button>
                        </form>

                        @if($socialLoginEnabled && (($googleService && !empty($googleService['client_id']) && !empty($googleService['status'])) || ($facebookService && !empty($facebookService['client_id']) && !empty($facebookService['status']))))
                            <div class="text-center text-muted my-4">or continue with social signup</div>
                            <div class="row g-3 align-items-center">
                                @if($googleService && !empty($googleService['client_id']) && !empty($googleService['status']))
                                    <div class="col-md-6">
                                        <div id="planner-google-register"></div>
                                    </div>
                                @endif
                                @if($facebookService && !empty($facebookService['client_id']) && !empty($facebookService['status']))
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-outline-primary btn-block" id="planner-facebook-register">Continue with Facebook</button>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{asset('public/assets/admin/js/vendor.min.js')}}"></script>
    <script src="{{asset('public/assets/admin/js/toastr.js')}}"></script>
    {!! Toastr::message() !!}
    @if($errors->any())
        <script>
            @foreach($errors->all() as $error)
            toastr.error(@json($error));
            @endforeach
        </script>
    @endif
    <script>
        const plannerSocialPrepareUrl = @json(route('planner.social.prepare'));
        const plannerSocialRegisterUrl = @json(route('planner.social.register'));
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        async function plannerSendSocial(payload) {
            const response = await fetch(plannerSocialPrepareUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const data = await response.json();
            if (!response.ok) {
                toastr.error(data.message || 'Social authentication failed.');
                return;
            }
            if (data.redirect_url) {
                window.location.href = data.redirect_url;
            }
        }

        function plannerDecodeJwt(token) {
            const payload = token.split('.')[1];
            return JSON.parse(atob(payload.replace(/-/g, '+').replace(/_/g, '/')));
        }

        @if($googleService && !empty($googleService['client_id']) && !empty($googleService['status']))
        window.handlePlannerGoogleRegister = function (response) {
            const decoded = plannerDecodeJwt(response.credential);
            plannerSendSocial({
                intent: 'register',
                medium: 'google',
                token: response.credential,
                unique_id: decoded.sub,
                email: decoded.email,
            });
        };
        @endif

        @if($facebookService && !empty($facebookService['client_id']) && !empty($facebookService['status']))
        window.fbAsyncInit = function() {
            FB.init({
                appId: @json($facebookService['client_id']),
                cookie: true,
                xfbml: false,
                version: 'v19.0'
            });
        };

        document.addEventListener('click', function(event) {
            if (event.target.id !== 'planner-facebook-register') {
                return;
            }

            FB.login(function(loginResponse) {
                if (!loginResponse.authResponse) {
                    toastr.error('Facebook sign-in was cancelled.');
                    return;
                }

                FB.api('/me', {fields: 'id,name,email'}, function(profile) {
                    plannerSendSocial({
                        intent: 'register',
                        medium: 'facebook',
                        token: loginResponse.authResponse.accessToken,
                        unique_id: profile.id,
                        email: profile.email,
                    });
                });
            }, {scope: 'email,public_profile'});
        });
        @endif

        const socialRegisterForm = document.getElementById('planner-social-register-form');
        if (socialRegisterForm) {
            socialRegisterForm.addEventListener('submit', async function(event) {
                event.preventDefault();
                const formData = new FormData(socialRegisterForm);
                const response = await fetch(plannerSocialRegisterUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                const data = await response.json();
                if (!response.ok) {
                    toastr.error(data.message || 'Unable to complete social signup.');
                    return;
                }
                window.location.href = data.redirect_url;
            });
        }
    </script>
    @if($googleService && !empty($googleService['client_id']) && !empty($googleService['status']))
        <script src="https://accounts.google.com/gsi/client" async defer onload="google.accounts.id.initialize({client_id: '{{ $googleService['client_id'] }}', callback: handlePlannerGoogleRegister});google.accounts.id.renderButton(document.getElementById('planner-google-register'), {theme: 'outline', size: 'large', width: '300'});"></script>
    @endif
    @if($facebookService && !empty($facebookService['client_id']) && !empty($facebookService['status']))
        <script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js"></script>
    @endif
</body>
</html>