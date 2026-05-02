<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Public Events | Planna</title>
    <style>
        :root {
            --ink: #16313d;
            --muted: #5f7380;
            --sand: #f7efe7;
            --mist: #eef4f5;
            --accent: #d15f2f;
            --card: rgba(255, 255, 255, 0.9);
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
                linear-gradient(180deg, var(--sand) 0%, var(--mist) 46%, #f7fafb 100%);
        }
        .page {
            max-width: 1220px;
            margin: 0 auto;
            padding: 34px 18px 72px;
        }
        .hero,
        .filters,
        .collection,
        .empty-state {
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }
        .hero {
            border-radius: 34px;
            padding: 38px;
            background: linear-gradient(145deg, rgba(255, 252, 248, 0.96), rgba(249, 239, 228, 0.9));
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(240px, 0.7fr);
            gap: 24px;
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
            font-size: clamp(42px, 5vw, 72px);
            line-height: 0.95;
            letter-spacing: -0.05em;
            max-width: 9ch;
        }
        .hero p {
            margin: 0;
            max-width: 60ch;
            line-height: 1.75;
            color: rgba(22, 49, 61, 0.74);
        }
        .hero-panel {
            border-radius: 28px;
            padding: 24px;
            background: linear-gradient(180deg, #17313c 0%, #204c61 100%);
            color: #fffaf4;
        }
        .hero-panel strong {
            display: block;
            font-size: 34px;
            line-height: 1;
            margin-bottom: 12px;
        }
        .hero-panel p {
            color: rgba(255, 250, 244, 0.72);
            margin-bottom: 18px;
        }
        .hero-panel ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 12px;
            color: rgba(255, 250, 244, 0.9);
        }
        .filters,
        .collection {
            margin-top: 24px;
            border-radius: 28px;
            background: var(--card);
            backdrop-filter: blur(12px);
        }
        .filters {
            padding: 24px;
        }
        .filters form {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            align-items: end;
        }
        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
            font-weight: 700;
        }
        .field input,
        .field select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 14px 16px;
            font: inherit;
            background: rgba(255,255,255,0.88);
            color: var(--ink);
        }
        .actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .button,
        .link-button,
        .card-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 14px 18px;
            font-weight: 700;
            text-decoration: none;
        }
        .button {
            border: none;
            background: var(--ink);
            color: #fff;
            cursor: pointer;
        }
        .link-button {
            color: var(--ink);
            background: rgba(22, 49, 61, 0.08);
        }
        .collection {
            padding: 24px;
        }
        .collection-header {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: end;
            margin-bottom: 24px;
        }
        .collection-header h2 {
            margin: 6px 0 0;
            font-size: 36px;
            letter-spacing: -0.05em;
        }
        .collection-header p {
            margin: 0;
            color: var(--muted);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }
        .card {
            border-radius: 24px;
            padding: 24px;
            background: #fff;
            border: 1px solid var(--border);
            box-shadow: 0 18px 36px rgba(22, 49, 61, 0.06);
        }
        .card-top,
        .card-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }
        .pill,
        .metric-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .pill { background: rgba(209, 95, 47, 0.12); color: #b54b21; }
        .metric-badge { background: rgba(22, 49, 61, 0.08); color: var(--ink); }
        .card h3 {
            margin: 18px 0 10px;
            font-size: 28px;
            letter-spacing: -0.05em;
        }
        .card p {
            margin: 0;
            color: rgba(22, 49, 61, 0.74);
            line-height: 1.7;
        }
        .meta-list {
            list-style: none;
            padding: 0;
            margin: 18px 0 0;
            display: grid;
            gap: 10px;
            color: rgba(22, 49, 61, 0.8);
        }
        .card-footer {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            align-items: end;
        }
        .metric strong {
            display: block;
            font-size: 20px;
        }
        .metric span {
            font-size: 12px;
            color: var(--muted);
        }
        .card-link {
            background: var(--ink);
            color: #fff;
        }
        .pagination { margin-top: 26px; }
        .empty-state {
            margin-top: 24px;
            border-radius: 28px;
            padding: 34px;
            background: rgba(255,255,255,0.8);
        }
        .empty-state h2 {
            margin: 0 0 10px;
            font-size: 28px;
        }
        .empty-state p {
            margin: 0;
            color: var(--muted);
            line-height: 1.7;
        }
        @media (max-width: 980px) {
            .hero,
            .filters form,
            .grid,
            .collection-header {
                grid-template-columns: 1fr;
                display: grid;
            }
            .actions {
                justify-content: stretch;
                flex-direction: column;
            }
            .card-footer {
                flex-direction: column;
                align-items: stretch;
            }
            .card-link,
            .button,
            .link-button {
                width: 100%;
            }
        }
        @media (max-width: 640px) {
            .page { padding: 20px 12px 56px; }
            .hero,
            .filters,
            .collection,
            .empty-state,
            .card { padding: 20px; }
            .hero h1 { font-size: 44px; }
            .collection-header h2 { font-size: 30px; }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="hero">
            <div>
                <p class="eyebrow">Public event directory</p>
                <h1>Find public events built for modern planning teams.</h1>
                <p>Browse launches, conferences, showcases, and community experiences published by planners on Planna. Private events stay protected behind secure links and never surface here.</p>
            </div>
            <aside class="hero-panel">
                <strong>{{ $events->total() }}</strong>
                <p>Approved public events currently discoverable across the platform.</p>
                <ul>
                    <li>Filter by city, format, or date</li>
                    <li>Open event pages with planner context and ticket information</li>
                    <li>Move from discovery into registration without storefront noise</li>
                </ul>
            </aside>
        </section>

        <section class="filters">
            <form method="GET" action="{{ route('events.public.index') }}">
                <div class="field">
                    <label for="location">Location</label>
                    <select id="location" name="location">
                        <option value="">Any city or venue</option>
                        @foreach($filterOptions['locations'] as $location)
                            <option value="{{ $location }}" @selected(request('location') === $location)>{{ $location }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="event_type">Format</label>
                    <select id="event_type" name="event_type">
                        <option value="">Any event format</option>
                        @foreach($filterOptions['event_types'] as $eventType)
                            <option value="{{ $eventType }}" @selected(request('event_type') === $eventType)>{{ ucfirst(str_replace('-', ' ', $eventType)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="date">Date</label>
                    <input id="date" name="date" type="date" value="{{ request('date') }}">
                </div>
                <div class="actions">
                    <button class="button" type="submit">Filter events</button>
                    <a class="link-button" href="{{ route('events.public.index') }}">Reset</a>
                </div>
            </form>
        </section>

        @if($events->count())
            <section class="collection">
                <div class="collection-header">
                    <div>
                        <p class="eyebrow">Discover</p>
                        <h2>{{ request()->hasAny(['location', 'date', 'event_type']) ? 'Filtered public events' : 'Current public events' }}</h2>
                    </div>
                    <p>Each page highlights planner ownership, event details, and ticket availability.</p>
                </div>

                <div class="grid">
                    @foreach($events as $event)
                        <article class="card">
                            <div class="card-top">
                                <span class="pill">{{ ucfirst(str_replace('-', ' ', $event->event_type)) }}</span>
                                <span class="metric-badge">{{ $event->ticketTypes->count() }} ticket types</span>
                            </div>
                            <h3>{{ $event->title }}</h3>
                            <p>{{ $event->notes ?: 'Public event details will be shared soon.' }}</p>
                            <ul class="meta-list">
                                <li>{{ $event->event_date ? $event->event_date->format('d M Y') : 'Date pending' }}</li>
                                <li>{{ $event->location ?: 'Location pending' }}</li>
                                <li>Planner: {{ trim(($event->planner->f_name ?? '') . ' ' . ($event->planner->l_name ?? '')) ?: 'Planner team' }}</li>
                                <li>Host: {{ $event->client?->name ?: 'Hosted event' }}</li>
                            </ul>
                            <div class="card-footer">
                                <div class="metric">
                                    <strong>{{ number_format((float) $event->guest_capacity) }}</strong>
                                    <span>Guest capacity</span>
                                </div>
                                <div class="metric">
                                    <strong>{{ $event->attendees->count() }}</strong>
                                    <span>Attendees recorded</span>
                                </div>
                                <a class="card-link" href="{{ route('events.public.show', ['slug' => $event->slug]) }}">Open event</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pagination">{!! $events->links() !!}</div>
            </section>
        @else
            <section class="empty-state">
                <h2>No public events match these filters yet.</h2>
                <p>Adjust the location, date, or format filters to widen the search, or check back once planners publish new public experiences.</p>
            </section>
        @endif
    </main>
</body>
</html>