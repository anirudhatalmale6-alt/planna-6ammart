@extends('layouts.landing.app')

@section('title', 'Create Event')

@section('content')
    <section class="pt-5 pb-5" style="background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%); min-height: 80vh;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background: rgba(16,185,129,0.1); color: #059669; font-weight: 600;">Plan Your Event</span>
                        <h1 class="h2 fw-bold mb-2" style="letter-spacing: -0.5px;">Create Event</h1>
                        <p class="text-muted">Set up your event in minutes. Choose between a private or public event.</p>
                    </div>

                    <div class="card border-0 rounded-4" style="box-shadow: 0 4px 20px rgba(0,0,0,0.06);">
                        <div class="card-body p-4 p-md-5">
                            <form action="{{ route('create-private-event.store') }}" method="post">
                                @csrf

                                <div class="mb-3">
                                    <label for="event_type" class="form-label small fw-semibold text-muted">Event Type</label>
                                    <select name="event_type" id="event_type" class="form-select form-select-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" onchange="toggleEventFields()">
                                        <option value="private">Private Event</option>
                                        <option value="public">Public Event</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="event_name" class="form-label small fw-semibold text-muted">Event Name</label>
                                    <input type="text" name="event_name" id="event_name" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. John's Surprise Birthday" required>
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="host_name" class="form-label small fw-semibold text-muted">Host Name</label>
                                        <input type="text" name="host_name" id="host_name" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="Your full name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="host_email" class="form-label small fw-semibold text-muted">Host Email</label>
                                        <input type="email" name="host_email" id="host_email" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="you@example.com" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="host_phone" class="form-label small fw-semibold text-muted">Host Phone <span class="fw-normal text-muted">(optional)</span></label>
                                    <input type="tel" name="host_phone" id="host_phone" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="+234 80x xxx xxxx">
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="event_date" class="form-label small fw-semibold text-muted">Event Date <span class="fw-normal text-muted">(optional)</span></label>
                                        <input type="date" name="event_date" id="event_date" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="expected_guests" class="form-label small fw-semibold text-muted">Expected Guests <span class="fw-normal text-muted">(optional)</span></label>
                                        <input type="number" name="expected_guests" id="expected_guests" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. 100" min="1">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="location" class="form-label small fw-semibold text-muted">Location <span class="fw-normal text-muted">(optional)</span></label>
                                    <input type="text" name="location" id="location" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. Lagos, Abuja...">
                                </div>

                                <div class="mb-3">
                                    <label for="budget_amount" class="form-label small fw-semibold text-muted">Budget (₦) <span class="fw-normal text-muted">(optional)</span></label>
                                    <input type="number" name="budget_amount" id="budget_amount" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. 5000000" min="0" step="1000">
                                </div>

                                <div class="mb-4">
                                    <label for="notes" class="form-label small fw-semibold text-muted">Notes <span class="fw-normal text-muted">(optional)</span></label>
                                    <textarea name="notes" id="notes" rows="3" class="form-control border-0 rounded-3" style="background: #f8f9fa;" placeholder="Any special requests or details..."></textarea>
                                </div>

                                <div id="public-event-fields" style="display: none;">
                                    <div class="mb-3">
                                        <label for="event_description" class="form-label small fw-semibold text-muted">Event Description <span class="fw-normal text-muted">(optional)</span></label>
                                        <textarea name="event_description" id="event_description" rows="4" class="form-control border-0 rounded-3" style="background: #f8f9fa;" placeholder="Describe your event to attract attendees..."></textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label for="public_event_category" class="form-label small fw-semibold text-muted">Event Category</label>
                                        <select name="public_event_category" id="public_event_category" class="form-select form-select-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;">
                                            <option value="">-- Select Category --</option>
                                            <option value="concert">Concert</option>
                                            <option value="karaoke_night">Karaoke Night</option>
                                            <option value="ladies_night">Ladies Night at Bar</option>
                                            <option value="meet_and_greet">Meet and Greet</option>
                                            <option value="picnic">Picnic Event</option>
                                            <option value="garage_sale">Garage Sale</option>
                                            <option value="trade_fair">Trade Fair</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="ticket_sales_enabled" id="ticket_sales_enabled" value="1" onchange="toggleTicketPrice()">
                                            <label class="form-check-label fw-semibold text-muted" for="ticket_sales_enabled">Enable Ticket Sales</label>
                                        </div>
                                    </div>

                                    <div class="mb-3" id="ticket-price-field" style="display: none;">
                                        <label for="ticket_price" class="form-label small fw-semibold text-muted">Ticket Price (₦)</label>
                                        <input type="number" name="ticket_price" id="ticket_price" class="form-control form-control-lg border-0 rounded-3" style="background: #f8f9fa; height: 52px;" placeholder="e.g. 5000" min="0" step="100">
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 rounded-3" style="background: #10b981; border-color: #10b981; font-weight: 600;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" class="me-1"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                    Create Event
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        function toggleEventFields() {
            var eventType = document.getElementById('event_type').value;
            var publicFields = document.getElementById('public-event-fields');
            if (eventType === 'public') {
                publicFields.style.display = 'block';
            } else {
                publicFields.style.display = 'none';
            }
        }

        function toggleTicketPrice() {
            var checkbox = document.getElementById('ticket_sales_enabled');
            var priceField = document.getElementById('ticket-price-field');
            if (checkbox.checked) {
                priceField.style.display = 'block';
            } else {
                priceField.style.display = 'none';
            }
        }
    </script>
@endsection
