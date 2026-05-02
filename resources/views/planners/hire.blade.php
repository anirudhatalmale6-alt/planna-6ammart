@extends('layouts.landing.app')

@section('title', 'Hire ' . $planner->display_name)

@section('content')
    <section class="pt-80 pb-80" style="background: linear-gradient(180deg, rgba(0,213,113,0.07) 0%, #ffffff 100%);">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-4">
                    <div class="bg-white rounded-4 shadow-sm border p-4 h-100">
                        <img src="{{ $planner->profile_image_url }}" alt="{{ $planner->display_name }}" class="rounded-4 mb-3" style="width:100%; max-height:260px; object-fit:cover;">
                        <h1 class="h3 mb-2">Hire {{ $planner->display_name }}</h1>
                        <p class="text-muted mb-3">Share your brief and this request will land in the planner workspace as a new lead.</p>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach($planner->specialties_list as $specialty)
                                <span class="badge badge-soft-info px-3 py-2">{{ $specialty }}</span>
                            @endforeach
                        </div>
                        <div class="small text-muted">Service areas: {{ $planner->service_areas ?: 'Available on request' }}</div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="bg-white rounded-4 shadow-sm border p-4 p-lg-5">
                        <div class="mb-4">
                            <h2 class="h4 mb-2">Planner request</h2>
                            <p class="text-muted mb-0">If you already have an event with this planner, select it below. Otherwise, create a new event brief now.</p>
                        </div>

                        <form method="post" action="{{ route('planners.hire.store', $planner->slug) }}">
                            @csrf

                            @if($customer && $existingEvents->count() > 0)
                                <div class="mb-4 border rounded-4 p-3 bg-light">
                                    <label class="form-label">Select an existing event</label>
                                    <select name="existing_event_id" class="form-control">
                                        <option value="">Create a new event brief instead</option>
                                        @foreach($existingEvents as $event)
                                            <option value="{{ $event->id }}" {{ old('existing_event_id') == $event->id ? 'selected' : '' }}>
                                                {{ $event->title }}{{ $event->event_date ? ' • ' . $event->event_date->format('d M Y') : '' }}{{ $event->location ? ' • ' . $event->location : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Your name</label>
                                    <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $prefill['contact_name'] ?? ($customer ? trim($customer->f_name . ' ' . $customer->l_name) : '')) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $prefill['contact_email'] ?? ($customer->email ?? '')) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $prefill['contact_phone'] ?? ($customer->phone ?? '')) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Event title</label>
                                    <input type="text" name="event_title" class="form-control" value="{{ old('event_title', $prefill['event_title'] ?? '') }}" placeholder="e.g. Ada & Tunde Wedding" >
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Event type</label>
                                    <input type="text" name="event_type" class="form-control" value="{{ old('event_type', $prefill['event_type'] ?? '') }}" placeholder="Wedding, Corporate summit, Birthday">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Event date</label>
                                    <input type="date" name="event_date" class="form-control" value="{{ old('event_date', $prefill['event_date'] ?? '') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Location</label>
                                    <input type="text" name="location" class="form-control" value="{{ old('location', $prefill['location'] ?? '') }}" placeholder="City or venue">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Guests</label>
                                    <input type="number" name="guest_capacity" min="1" class="form-control" value="{{ old('guest_capacity', $prefill['guest_capacity'] ?? '') }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Budget</label>
                                    <input type="number" name="budget_amount" min="0" step="0.01" class="form-control" value="{{ old('budget_amount', $prefill['budget_amount'] ?? '') }}" placeholder="2500000">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Event brief</label>
                                    <textarea name="message" rows="5" class="form-control" placeholder="Tell the planner what kind of support you need, your priorities, budget guardrails, and guest experience expectations.">{{ old('message', $prefill['message'] ?? '') }}</textarea>
                                </div>
                            </div>

                            <div class="d-flex gap-2 mt-4 flex-wrap">
                                <button type="submit" class="btn btn--primary">Send planner request</button>
                                <a href="{{ route('planners.show', $planner->slug) }}" class="btn btn-outline-secondary">Back to profile</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection