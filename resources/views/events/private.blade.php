<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event->title }} | Private Event</title>
    <style>
        :root {
            --ink: #16313d;
            --muted: #617581;
            --sand: #f6eee5;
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
        .ticket-card,
        .access-card,
        .metric-card {
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .hero {
            border-radius: 34px;
            padding: 38px;
            background: linear-gradient(145deg, rgba(255, 252, 248, 0.96), rgba(249, 239, 228, 0.9));
        }
        .eyebrow {
            margin: 0 0 12px;
            text-transform: uppercase;
            letter-spacing: 0.22em;
            font-size: 11px;
            color: var(--accent);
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
            color: rgba(22, 49, 61, 0.76);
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
            background: rgba(22,49,61,0.08);
            color: var(--ink);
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
        .section h2,
        .access-card h2 {
            margin: 0 0 18px;
            font-size: 28px;
            letter-spacing: -0.05em;
        }
        .detail-grid,
        .metric-grid,
        .ticket-grid {
            display: grid;
            gap: 14px;
        }
        .detail-grid,
        .metric-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .detail,
        .metric-card,
        .access-card {
            border-radius: 24px;
            padding: 22px;
            background: #fff;
            border: 1px solid var(--border);
        }
        .detail span,
        .metric-card span,
        .ticket-card span,
        .access-card span {
            display: block;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-size: 11px;
            color: var(--muted);
            font-weight: 700;
        }
        .detail strong,
        .metric-card strong,
        .ticket-card strong {
            display: block;
            font-size: 20px;
            line-height: 1.35;
        }
        .detail p,
        .metric-card p,
        .ticket-card p,
        .access-card p {
            margin: 8px 0 0;
            color: rgba(22, 49, 61, 0.72);
            line-height: 1.7;
        }
        .stack { display: grid; gap: 18px; }
        .access-card {
            background: linear-gradient(180deg, #17313c 0%, #204c61 100%);
            color: #fffaf4;
        }
        .access-card span,
        .access-card p { color: rgba(255, 250, 244, 0.74); }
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
            .metric-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .page { padding: 20px 12px 56px; }
            .hero,
            .section,
            .ticket-card,
            .access-card,
            .metric-card,
            .detail { padding: 20px; }
            .hero h1 { font-size: 44px; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="hero">
            <p class="eyebrow">Private event access</p>
            <h1>{{ $event->title }}</h1>
            <p>This page is intentionally private. It is available only through a secure access link, giving hosts and invited attendees a focused event experience without public discovery.</p>
            <div class="chips">
                <span class="chip">{{ ucfirst(str_replace('-', ' ', $event->event_type)) }}</span>
                <span class="chip">{{ $event->event_date ? $event->event_date->format('d M Y') : 'Date pending' }}</span>
                <span class="chip">{{ $event->location ?: 'Location pending' }}</span>
                <span class="chip">{{ number_format((float) $event->guest_capacity) }} guest capacity</span>
            </div>
        </section>

        <section class="layout">
            <div class="section">
                <h2>Private event brief</h2>
                <div class="detail-grid">
                    <article class="detail">
                        <span>Planner</span>
                        <strong>{{ trim(($event->planner->f_name ?? '') . ' ' . ($event->planner->l_name ?? '')) ?: 'Planner team' }}</strong>
                        <p>The planner responsible for production, owners, and internal coordination.</p>
                    </article>
                    <article class="detail">
                        <span>Host</span>
                        <strong>{{ $event->client?->name ?: 'Private host' }}</strong>
                        <p>The owner or household behind this invite-only experience.</p>
                    </article>
                    <article class="detail">
                        <span>Status</span>
                        <strong>{{ ucfirst($event->status) }}</strong>
                        <p>Private events remain outside public search even when actively managed.</p>
                    </article>
                    <article class="detail">
                        <span>Notes</span>
                        <strong>{{ $event->notes ?: 'No event notes have been shared yet.' }}</strong>
                        <p>Private planning context shared with invited participants only.</p>
                    </article>
                </div>
            </div>

            <aside class="stack">
                <section class="access-card">
                    <span>Secure access</span>
                    <h2>Private by design.</h2>
                    <p>Only people with this secure event link can open the page. The event will not appear in the public catalogue or search experience.</p>
                </section>
                <section class="section">
                    <h2>Operational snapshot</h2>
                    <div class="metric-grid">
                        <article class="metric-card">
                            <span>Invited owners</span>
                            <strong>{{ $event->owners->count() }}</strong>
                            <p>Stakeholders collaborating on event planning.</p>
                        </article>
                        <article class="metric-card">
                            <span>Ticket tiers</span>
                            <strong>{{ $event->ticketTypes->count() }}</strong>
                            <p>Access options available for invited guests.</p>
                        </article>
                        <article class="metric-card">
                            <span>Attendees</span>
                            <strong>{{ $event->attendees->count() }}</strong>
                            <p>Guests currently registered to attend.</p>
                        </article>
                        <article class="metric-card">
                            <span>Vendors</span>
                            <strong>{{ $event->vendorAssignments->count() }}</strong>
                            <p>External partners supporting the event.</p>
                        </article>
                    </div>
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
                            <p>{{ $ticketType->description ?: 'Private-event access tier for invited guests.' }}</p>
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