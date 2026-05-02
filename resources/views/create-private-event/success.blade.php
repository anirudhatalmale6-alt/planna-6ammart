@extends('layouts.landing.app')

@section('title', 'Event Created')

@section('content')
    <section class="pt-5 pb-5" style="background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%); min-height: 80vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="text-center mb-4">
                        <div class="mb-3 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 72px; height: 72px; background: rgba(16,185,129,0.1);">
                            <svg width="36" height="36" fill="none" stroke="#10b981" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <h1 class="h2 fw-bold mb-2" style="letter-spacing: -0.5px;">Event Created!</h1>
                        <p class="text-muted">Your {{ session('event_type', 'private') }} event <strong>{{ session('event_name', 'Untitled Event') }}</strong> has been created successfully.</p>
                        @if(session('event_type') === 'public')
                            <div class="alert alert-info rounded-3 text-start" role="alert">
                                <strong>Notice:</strong> Public events require admin approval before they are listed. You will be notified once your event is approved.
                            </div>
                        @endif
                    </div>

                    <div class="card border-0 rounded-4 mb-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="card-body p-4 p-md-5">
                            <h5 class="fw-bold mb-3">Save these details securely</h5>

                            <div class="mb-3 p-3 rounded-3" style="background: #f8f9fa;">
                                <label class="form-label small fw-semibold text-muted mb-1">Event Access Token</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-0 fw-bold" style="background: transparent;" value="{{ session('event_token') }}" readonly id="event-token">
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('event-token')">Copy</button>
                                </div>
                                <div class="form-text">Share this with guests to let them view event details.</div>
                            </div>

                            <div class="p-3 rounded-3" style="background: #f8f9fa;">
                                <label class="form-label small fw-semibold text-muted mb-1">Owner Access Token</label>
                                <div class="input-group">
                                    <input type="text" class="form-control border-0 fw-bold" style="background: transparent;" value="{{ session('owner_token') }}" readonly id="owner-token">
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyToClipboard('owner-token')">Copy</button>
                                </div>
                                <div class="form-text">Keep this private. Use it to manage your event.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid d-sm-flex gap-2 justify-content-center">
                        <a href="{{ route('event-access.form') }}" class="btn btn-outline-secondary rounded-pill px-4">Access Event</a>
                        <a href="{{ route('event-planning.start') }}" class="btn btn--primary rounded-pill px-4">Plan with Vendors</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function copyToClipboard(elementId) {
            var copyText = document.getElementById(elementId);
            copyText.select();
            copyText.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(copyText.value).then(function() {
                var btn = copyText.nextElementSibling;
                var original = btn.innerText;
                btn.innerText = 'Copied!';
                setTimeout(function() { btn.innerText = original; }, 1500);
            });
        }
    </script>
@endsection
