@extends('layouts.landing.app')

@section('title', 'Plan Your Event')

@section('content')
    <section class="pt-5 pb-5" style="background: linear-gradient(180deg, #fff8f5 0%, #ffffff 100%); min-height: 80vh;">
        <div class="container">
            <div class="text-center mb-5">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(209,95,47,0.1); color: #d15f2f; font-weight: 600;">Event Planner</span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.5px;">What are you planning?</h1>
                <p class="text-muted lead d-none d-md-block">Select your event type and we'll build your vendor checklist.</p>
            </div>

            <div class="row g-4 justify-content-center mb-5">
                @foreach($eventTypes as $key => $label)
                    <div class="col-6 col-md-4 col-lg-3">
                        <button type="button" class="btn btn-outline-secondary w-100 py-4 rounded-4 event-type-btn" data-type="{{ $key }}" style="border-width: 2px; transition: all 0.2s; height: 100%;" onmouseover="this.style.borderColor='#d15f2f';this.style.color='#d15f2f';" onmouseout="if(!this.classList.contains('active')){this.style.borderColor='';this.style.color='';}">
                            <div class="mb-2" style="font-size: 2rem;">
                                {{ \App\Support\EventPlanningBlueprint::eventTypeEmoji($key) }}
                            </div>
                            <div class="fw-semibold">{{ $label }}</div>
                        </button>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('event-planning.blueprint') }}" method="get" id="planning-form" class="d-none">
                <input type="hidden" name="event_type" id="selected-event-type">
                <div class="card border-0 rounded-4 mx-auto" style="max-width: 600px; box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                    <div class="card-body p-4 p-md-5">
                        <h3 class="h5 fw-bold mb-4 text-center">Tell us a bit more</h3>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Event Location</label>
                            <input type="text" name="location" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. Lagos, Abuja, Ikeja...">
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">Your Budget (₦)</label>
                            <input type="number" name="budget" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. 5000000" min="0" step="1000">
                        </div>
                        <button type="submit" class="btn btn--primary btn-lg w-100 rounded-3">Generate Vendor Checklist</button>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var buttons = document.querySelectorAll('.event-type-btn');
            var form = document.getElementById('planning-form');
            var input = document.getElementById('selected-event-type');

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    buttons.forEach(function (b) {
                        b.classList.remove('active');
                        b.style.borderColor = '';
                        b.style.background = '';
                        b.style.color = '';
                    });
                    btn.classList.add('active');
                    btn.style.borderColor = '#d15f2f';
                    btn.style.background = 'rgba(209,95,47,0.05)';
                    btn.style.color = '#d15f2f';

                    input.value = btn.dataset.type;
                    form.classList.remove('d-none');
                    form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                });
            });
        });
    </script>
@endsection
