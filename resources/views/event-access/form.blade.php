@extends('layouts.landing.app')

@section('title', 'User Event Access')

@section('content')
    <section class="pt-5 pb-5" style="background: linear-gradient(180deg, #fff8f5 0%, #ffffff 100%); min-height: 80vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-5">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(209,95,47,0.1); color: #d15f2f; font-weight: 600;">Event Access</span>
                        <h1 class="h2 fw-bold mb-2" style="letter-spacing: -0.5px;">Access Your Event</h1>
                        <p class="text-muted">Enter your event access token to view details, milestones, and vendor assignments.</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger rounded-3 mb-4">{{ session('error') }}</div>
                    @endif

                    <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('event-access.submit') }}" method="post">
                                @csrf
                                <div class="mb-4">
                                    <label for="access_token" class="form-label small fw-semibold text-muted">Access Token</label>
                                    <input type="text" name="access_token" id="access_token" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="Paste your event token here..." required autofocus>
                                    <div class="form-text mt-2">You can find this token in your invite email or from your event planner.</div>
                                </div>
                                <button type="submit" class="btn btn--primary btn-lg w-100 rounded-3">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" class="me-1"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                                    Access Event
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <p class="text-muted small mb-2">Don't have a token?</p>
                        <a href="{{ route('create-private-event.form') }}" class="btn btn-outline-secondary rounded-pill btn-sm">Create a Private Event</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
