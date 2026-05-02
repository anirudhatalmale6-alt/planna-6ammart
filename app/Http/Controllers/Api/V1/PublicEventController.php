<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PlannerEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use function config;

class PublicEventController extends Controller
{
    /**
     * Store a newly created public event.
     * Requires customer authentication.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate input (basic example, expand as needed)
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_type' => 'required|string|max:64',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'guest_capacity' => 'nullable|integer|min:1',
            'budget_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'shared_gallery_enabled' => 'boolean',
            'allow_attendee_gallery_uploads' => 'boolean',
            'gift_registry_enabled' => 'boolean',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $event = new \App\Models\PlannerEvent();
        $event->title = $validated['title'];
        $event->event_type = $validated['event_type'];
        $event->event_date = $validated['event_date'] ?? null;
        $event->location = $validated['location'] ?? null;
        $event->guest_capacity = $validated['guest_capacity'] ?? null;
        $event->budget_amount = $validated['budget_amount'] ?? null;
        $event->notes = $validated['notes'] ?? null;
        $event->shared_gallery_enabled = $validated['shared_gallery_enabled'] ?? false;
        $event->allow_attendee_gallery_uploads = $validated['allow_attendee_gallery_uploads'] ?? false;
        $event->gift_registry_enabled = $validated['gift_registry_enabled'] ?? false;
        $event->latitude = $validated['latitude'] ?? null;
        $event->longitude = $validated['longitude'] ?? null;
        $event->status = 'active';
        $event->approval_status = 'pending';
        $event->is_featured = false;
        $event->slug = Str::slug($event->title) . '-' . uniqid();
        $event->client_id = $user->id;

        $event->save();

        return response()->json([
            'message' => 'Event created successfully',
            'data' => [
                'id' => $event->id,
                'slug' => $event->slug,
                'public_url' => $this->eventPublicUrl($event->slug),
            ]
        ], 201);
    }
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['location', 'date', 'event_type']);
        $perPage = (int) $request->query('limit', 12);
        $perPage = max(1, min($perPage, 24));

        $events = PlannerEvent::query()
            ->publiclyListed()
            ->applyPublicFilters($filters)
            ->with(['planner', 'client', 'approvedMedia'])
            ->withCount(['ticketTypes', 'attendees', 'vendorAssignments'])
            ->orderByRaw('event_date is null')
            ->orderBy('event_date')
            ->paginate($perPage);

        return new JsonResponse([
            'data' => array_values(array_map(fn (PlannerEvent $event) => $this->transformListItem($event), $events->items())),
            'meta' => [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'total' => $events->total(),
            ],
            'filters' => [
                'location' => array_values(array_filter(
                    PlannerEvent::query()
                        ->publiclyListed()
                        ->whereNotNull('location')
                        ->where('location', '!=', '')
                        ->orderBy('location')
                        ->distinct()
                        ->pluck('location')
                        ->all()
                )),
                'event_type' => array_values(array_filter(
                    PlannerEvent::query()
                        ->publiclyListed()
                        ->orderBy('event_type')
                        ->distinct()
                        ->pluck('event_type')
                        ->all()
                )),
            ],
        ]);
    }

    public function featured(Request $request): JsonResponse
    {
        $limit = (int) $request->query('limit', 6);
        $limit = max(1, min($limit, 12));

        $events = PlannerEvent::query()
            ->publiclyListed()
            ->with(['planner', 'client', 'approvedMedia'])
            ->withCount(['ticketTypes', 'attendees'])
            ->orderByDesc('is_featured')
            ->orderByRaw('event_date is null')
            ->orderBy('event_date')
            ->limit($limit)
            ->get();

        return new JsonResponse([
            'data' => $events->map(fn (PlannerEvent $event) => $this->transformListItem($event))->values()->all(),
        ]);
    }

    public function show(string $slug): JsonResponse
    {
        $event = PlannerEvent::query()
            ->publiclyListed()
            ->where('slug', $slug)
            ->with([
                'planner',
                'client',
                'ticketTypes.attendees',
                'attendees.ticketType',
                'approvedMedia.attendee',
                'gifts.contributions',
                'vendorAssignments.serviceVendor.category',
            ])
            ->firstOrFail();

        $gallery = [];

        foreach (($event->gallery ?? []) as $item) {
            $galleryItem = is_array($item)
                ? [
                    'url' => $item['url'] ?? null,
                    'alt' => $item['alt'] ?? null,
                ]
                : [
                    'url' => is_string($item) ? $item : null,
                    'alt' => $event->title,
                ];

            if ($this->hasValue($galleryItem['url'] ?? null)) {
                $gallery[] = $galleryItem;
            }
        }

        $sharedGallery = $event->approvedMedia->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->file_url,
                'alt' => $media->caption ?: $media->uploaded_by_name ?: 'Event media',
                'caption' => $media->caption,
                'media_type' => $media->media_type,
                'uploaded_by' => $media->uploaded_by_name,
            ];
        });

        foreach ($sharedGallery as $item) {
            if (($item['media_type'] ?? null) !== 'image' || ! $this->hasValue($item['url'] ?? null)) {
                continue;
            }

            $gallery[] = [
                'url' => $item['url'],
                'alt' => $item['alt'],
                'caption' => $item['caption'] ?? null,
            ];
        }

        $gallery = $this->uniqueByUrl($gallery);

        return new JsonResponse([
            'data' => [
                'id' => $event->id,
                'title' => $event->title,
                'slug' => $event->slug,
                'event_type' => $event->event_type,
                'event_type_label' => Str::headline(str_replace('-', ' ', $event->event_type)),
                'status' => $event->status,
                'approval_status' => $event->approval_status,
                'is_featured' => (bool) $event->is_featured,
                'event_date' => $event->event_date?->toDateString(),
                'formatted_event_date' => $event->event_date?->format('d M Y'),
                'location' => $event->location,
                'guest_capacity' => $event->guest_capacity,
                'budget_amount' => (float) $event->budget_amount,
                'notes' => $event->notes,
                'shared_gallery_enabled' => (bool) $event->shared_gallery_enabled,
                'allow_attendee_gallery_uploads' => (bool) $event->allow_attendee_gallery_uploads,
                'gift_registry_enabled' => (bool) $event->gift_registry_enabled,
                'coordinates' => [
                    'latitude' => $event->latitude,
                    'longitude' => $event->longitude,
                ],
                'planner_name' => trim(($event->planner->f_name ?? '') . ' ' . ($event->planner->l_name ?? '')) ?: 'Planner team',
                'client_name' => $event->client?->name ?: 'Hosted event',
                'public_url' => $this->eventPublicUrl($event->slug),
                'counts' => [
                    'views' => (int) ($event->views_count ?? 0),
                    'ticket_types' => $event->ticketTypes->count(),
                    'tickets_sold' => (int) $event->ticketTypes->sum('sold'),
                    'attendees' => $event->attendees->count(),
                    'vendor_assignments' => $event->vendorAssignments->count(),
                    'shared_uploads' => $event->approvedMedia->count(),
                    'gift_items' => $event->gifts->count(),
                ],
                'gallery' => $gallery,
                'shared_gallery' => $sharedGallery->values(),
                'purchase_enabled' => $event->ticketTypes->contains(fn ($ticketType) => $ticketType->is_on_sale),
                'gift_registry' => $event->gifts->map(function ($gift) {
                    return [
                        'id' => $gift->id,
                        'title' => $gift->title,
                        'description' => $gift->description,
                        'target_amount' => (float) $gift->target_amount,
                        'pledged_amount' => (float) $gift->pledged_amount,
                        'remaining_amount' => (float) $gift->remaining_amount,
                        'progress_percentage' => (int) $gift->progress_percentage,
                        'contribution_mode' => $gift->contribution_mode,
                        'status' => $gift->status,
                        'image_full_url' => $gift->image_full_url,
                        'contributors_count' => $gift->contributions->count(),
                    ];
                })->values(),
                'ticket_types' => $event->ticketTypes->map(function ($ticketType) {
                    return [
                        'id' => $ticketType->id,
                        'name' => $ticketType->name,
                        'description' => $ticketType->description,
                        'price' => (float) $ticketType->price,
                        'quantity' => $ticketType->quantity,
                        'sold' => (int) $ticketType->sold,
                        'remaining_quantity' => $ticketType->remaining_quantity,
                        'sale_start' => $ticketType->sale_start?->toIso8601String(),
                        'sale_end' => $ticketType->sale_end?->toIso8601String(),
                        'formatted_sale_start' => $ticketType->sale_start?->format('d M Y, h:i A'),
                        'formatted_sale_end' => $ticketType->sale_end?->format('d M Y, h:i A'),
                        'is_on_sale' => (bool) $ticketType->is_on_sale,
                        'status' => $ticketType->status,
                        'attendees_count' => $ticketType->attendees->count(),
                    ];
                })->values(),
                'vendor_assignments' => $event->vendorAssignments->map(function ($assignment) {
                    $serviceVendor = $assignment->serviceVendor;

                    return [
                        'id' => $assignment->id,
                        'service_category' => $assignment->service_category,
                        'vendor_name' => $assignment->vendor_name,
                        'status' => $assignment->status,
                        'notes' => $assignment->notes,
                        'service_vendor' => $serviceVendor ? [
                            'id' => $serviceVendor->id,
                            'vendor_name' => $serviceVendor->vendor_name,
                            'short_description' => $serviceVendor->short_description,
                            'price_range_label' => $serviceVendor->price_range_label,
                            'service_location' => $serviceVendor->service_location,
                            'rating' => (float) $serviceVendor->rating,
                            'category_name' => $serviceVendor->category?->name,
                            'contact_phone' => $serviceVendor->contact_phone,
                            'contact_email' => $serviceVendor->contact_email,
                        ] : null,
                    ];
                })->values(),
            ],
        ]);
    }

    private function transformListItem(PlannerEvent $event): array
    {
        // Prefer DB cover_image_url if set, else fallback to gallery/approvedMedia
        if ($event->cover_image_url) {
            $coverImage = [
                'url' => asset($event->cover_image_url),
                'alt' => $event->title,
            ];
        } else {
            $coverImage = null;
            foreach (($event->gallery ?? []) as $item) {
                $candidate = is_array($item)
                    ? [
                        'url' => $item['url'] ?? null,
                        'alt' => $item['alt'] ?? $event->title,
                    ]
                    : [
                        'url' => is_string($item) ? $item : null,
                        'alt' => $event->title,
                    ];
                if ($this->hasValue($candidate['url'] ?? null)) {
                    $coverImage = $candidate;
                    break;
                }
            }
            if (! $coverImage) {
                $approvedCover = $event->approvedMedia
                    ->first(fn ($media) => $media->media_type === 'image' && $this->hasValue($media->file_url));
                if ($approvedCover) {
                    $coverImage = [
                        'url' => $approvedCover->file_url,
                        'alt' => $approvedCover->caption ?: $approvedCover->uploaded_by_name ?: $event->title,
                    ];
                }
            }
        }

        return [
            'id' => $event->id,
            'title' => $event->title,
            'slug' => $event->slug,
            'event_type' => $event->event_type,
            'event_type_label' => Str::headline(str_replace('-', ' ', $event->event_type)),
            'status' => $event->status,
            'approval_status' => $event->approval_status,
            'is_featured' => (bool) $event->is_featured,
            'event_date' => $event->event_date?->toDateString(),
            'formatted_event_date' => $event->event_date?->format('d M Y'),
            'location' => $event->location,
            'coordinates' => [
                'latitude' => $event->latitude,
                'longitude' => $event->longitude,
            ],
            'guest_capacity' => $event->guest_capacity,
            'budget_amount' => (float) $event->budget_amount,
            'notes' => $event->notes,
            'planner_name' => trim(($event->planner->f_name ?? '') . ' ' . ($event->planner->l_name ?? '')) ?: 'Planner team',
            'client_name' => $event->client?->name ?: 'Hosted event',
            'views_count' => (int) ($event->views_count ?? 0),
            'ticket_types_count' => $event->ticket_types_count ?? 0,
            'attendees_count' => $event->attendees_count ?? 0,
            'vendor_assignments_count' => $event->vendor_assignments_count ?? 0,
            'cover_image_url' => $coverImage['url'] ?? null,
            'cover_image_alt' => $coverImage['alt'] ?? $event->title,
            'public_url' => $this->eventPublicUrl($event->slug),
        ];
    }

    public function recordView(Request $request, string $slug): JsonResponse
    {
        $event = PlannerEvent::query()
            ->publiclyListed()
            ->where('slug', $slug)
            ->firstOrFail();

        $signature = sha1(implode('|', [
            (string) $event->id,
            (string) $request->ip(),
            (string) $request->userAgent(),
        ]));

        $cacheKey = 'public-event-view:'.$signature;
        $alreadyCounted = Cache::has($cacheKey);

        if (! $alreadyCounted) {
            $event->increment('views_count');
            Cache::put($cacheKey, true, now()->addDay());
            $event->refresh();
        }

        return new JsonResponse([
            'data' => [
                'slug' => $event->slug,
                'views_count' => (int) ($event->views_count ?? 0),
                'counted' => ! $alreadyCounted,
            ],
        ]);
    }

    private function eventPublicUrl(?string $slug): string
    {
        return rtrim((string) config('app.url', ''), '/') . '/event/' . ltrim((string) $slug, '/');
    }

    private function hasValue(mixed $value): bool
    {
        return $value !== null && $value !== '';
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    private function uniqueByUrl(array $items): array
    {
        $unique = [];
        $seen = [];

        foreach ($items as $item) {
            $url = (string) ($item['url'] ?? '');

            if ($url === '' || isset($seen[$url])) {
                continue;
            }

            $seen[$url] = true;
            $unique[] = $item;
        }

        return $unique;
    }
}
