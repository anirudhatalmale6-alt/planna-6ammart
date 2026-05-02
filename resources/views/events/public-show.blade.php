<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} | Public Event</title>
    <style>
        :root {
            --ink: #16313d;
            --muted: #617581;
            --sand: #f7efe7;
            --mist: #eef4f5;
            --accent: #d15f2f;
            --card: rgba(255, 255, 255, 0.92);
            --border: rgba(22, 49, 61, 0.1);
            --shadow: 0 26px 60px rgba(22, 49, 61, 0.1);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Space Grotesk", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at top left, rgba(209, 95, 47, 0.12), transparent 28%),
                radial-gradient(circle at top right, rgba(23, 49, 60, 0.12), transparent 30%),
                linear-gradient(180deg, var(--sand) 0%, var(--mist) 44%, #f7fafb 100%);
        }
        .page { max-width: 1220px; margin: 0 auto; padding: 34px 18px 72px; }
        .hero,
        .section,
        .ticket-card {
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .hero {
            border-radius: 34px;
            padding: 38px;
            background: linear-gradient(180deg, #17313c 0%, #204c61 100%);
            color: #fffaf4;
        }
        .eyebrow {
            margin: 0 0 12px;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            font-size: 11px;
            color: rgba(255, 250, 244, 0.72);
            font-weight: 700;
        }
        .hero h1 {
            margin: 0 0 14px;
            font-size: clamp(42px, 5vw, 76px);
            line-height: 0.94;
            letter-spacing: -0.05em;
            max-width: 10ch;
        }
        .hero p {
            margin: 0;
            max-width: 62ch;
            line-height: 1.75;
            color: rgba(255, 250, 244, 0.76);
        }
        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 22px;
        }
        .chip {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 13px;
            border-radius: 999px;
            background: rgba(255,255,255,0.1);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
        }
        .layout {
            margin-top: 24px;
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
            gap: 20px;
        }
        .section {
            border-radius: 28px;
            padding: 28px;
            background: var(--card);
            backdrop-filter: blur(12px);
        }
        .section h2 {
            margin: 0 0 18px;
            font-size: 28px;
            letter-spacing: -0.05em;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .detail {
            border-radius: 22px;
            background: #fff;
            padding: 18px;
            border: 1px solid var(--border);
        }
        .detail span,
        .snapshot-card span,
        .ticket-card span,
        .narrative-card span {
            display: block;
            margin-bottom: 7px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 11px;
            color: var(--muted);
            font-weight: 700;
        }
        .detail strong,
        .snapshot-card strong,
        .ticket-card strong {
            display: block;
            font-size: 20px;
            line-height: 1.35;
        }
        .detail p,
        .snapshot-card p,
        .ticket-card p,
        .narrative-card p {
            margin: 8px 0 0;
            color: rgba(22, 49, 61, 0.72);
            line-height: 1.7;
        }
        .stack {
            display: grid;
            gap: 18px;
        }
        .snapshot-card,
        .narrative-card {
            border-radius: 24px;
            padding: 22px;
            background: #fff;
            border: 1px solid var(--border);
        }
        .snapshot-grid,
        .ticket-grid {
            display: grid;
            gap: 14px;
        }
        .snapshot-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ticket-grid {
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        }
        .ticket-card {
            border-radius: 24px;
            padding: 22px;
            background: #fff;
        }
        .ticket-meta {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
            display: grid;
            gap: 8px;
            color: rgba(22, 49, 61, 0.76);
        }
        @media (max-width: 980px) {
            .layout,
            .detail-grid,
            .snapshot-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .page { padding: 20px 12px 56px; }
            .hero,
            .section,
            .ticket-card,
            .snapshot-card,
            .narrative-card,
            .detail { padding: 20px; }
            .hero h1 { font-size: 44px; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="hero">
            <p class="eyebrow">Public event page</p>
            <h1>{{ $event->title }}</h1>
            <p>This event is publicly discoverable on Planna, making it easy for new attendees to understand the experience, review ticket access, and connect the event back to its planning team.</p>
            <div class="chips">
                <span class="chip">{{ ucfirst(str_replace('-', ' ', $event->event_type)) }}</span>
                <span class="chip">{{ $event->event_date ? $event->event_date->format('d M Y') : 'Date pending' }}</span>
                <span class="chip">{{ $event->location ?: 'Location pending' }}</span>
                <span class="chip">{{ number_format((float) $event->guest_capacity) }} guest capacity</span>
            </div>
        </section>

        <section class="layout">
            <div class="section">
                <h2>Event brief</h2>
                <div class="detail-grid">
                    <article class="detail">
                        <span>Planner</span>
                        <strong>{{ trim(($event->planner->f_name ?? '') . ' ' . ($event->planner->l_name ?? '')) ?: 'Planner team' }}</strong>
                        <p>The planner managing this experience, approvals, and vendor coordination.</p>
                    </article>
                    <article class="detail">
                        <span>Host</span>
                        <strong>{{ $event->client?->name ?: 'Hosted event' }}</strong>
                        <p>The event owner or organizing party behind the public listing.</p>
                    </article>
                    <article class="detail">
                        <span>Publishing status</span>
                        <strong>{{ ucfirst($event->status) }}</strong>
                        <p>Approved public events remain discoverable until planners unpublish them.</p>
                    </article>
                    <article class="detail">
                        <span>Notes</span>
                        <strong>{{ $event->notes ?: 'Event details will be expanded soon.' }}</strong>
                        <p>Use this summary to understand the intended experience and audience.</p>
                    </article>
                </div>
            </div>

            <aside class="stack">
                <section class="section">
                    <h2>Live snapshot</h2>
                    <div class="snapshot-grid">
                        <article class="snapshot-card">
                            <span>Ticket tiers</span>
                            <strong>{{ $event->ticketTypes->count() }}</strong>
                            <p>Configured access options for attendees.</p>
                        </article>
                        <article class="snapshot-card">
                            <span>Attendees</span>
                            <strong>{{ $event->attendees->count() }}</strong>
                            <p>Guests currently recorded against this event.</p>
                        </article>
                        <article class="snapshot-card">
                            <span>Vendors</span>
                            <strong>{{ $event->vendorAssignments->count() }}</strong>
                            <p>Booked or shortlisted vendor partners connected to delivery.</p>
                        </article>
                        <article class="snapshot-card">
                            <span>Budget</span>
                            <strong>N{{ number_format((float) $event->budget_amount, 0) }}</strong>
                            <p>Planner-side budget context for production scope.</p>
                        </article>
                    </div>
                </section>
                <section class="narrative-card">
                    <span>Why this page exists</span>
                    <h2 style="margin:0; font-size:28px; letter-spacing:-0.05em;">A cleaner public event experience.</h2>
                    <p>This page is designed for event discovery and registration, not storefront browsing. It keeps the focus on the event story, the planning team, and the ticket experience.</p>
                </section>
            </aside>
        </section>

        @if($event->ticketTypes->isNotEmpty())
            <section class="section" style="margin-top: 24px;">
                <h2>Ticket access</h2>
                <div class="ticket-grid">
                    @foreach($event->ticketTypes as $ticketType)
                        <article class="ticket-card">
                            <span>{{ ucfirst(str_replace('_', ' ', $ticketType->status)) }}</span>
                            <strong>{{ $ticketType->name }}</strong>
                            <p>{{ $ticketType->description ?: 'Ticket access tier for this event.' }}</p>
                            <div class="ticket-meta">
                                <div><strong>N{{ number_format((float) $ticketType->price, 0) }}</strong> price</div>
                                <div>{{ number_format((float) $ticketType->quantity) }} total seats configured</div>
                                <div>{{ number_format((float) $ticketType->sold) }} sold so far</div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
</body>
</html>