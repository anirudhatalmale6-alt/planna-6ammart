<?php

namespace App\Http\Controllers\Api\V1;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\EventServiceVendor;
use App\Models\Order;
use App\Models\Planner;
use App\Models\PlannerEvent;
use App\Models\PlannerEventAttendee;
use App\Models\PlannerEventGift;
use App\Models\PlannerEventGiftContribution;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EventExperienceController extends Controller
{
    public function orderAttendees(Request $request): JsonResponse
    {
        $authenticatedUser = $request->user();

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer',
            'guest_id' => $authenticatedUser ? 'nullable' : 'required',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $order = $this->resolveOrder($request, (int) $request->order_id);

        if (! $order || ! $order->event_id || ! $order->ticket_id) {
            return response()->json(['message' => 'Order not eligible for attendee registration.'], 404);
        }

        $detail = $order->details->first();
        $itemDetails = json_decode($detail?->item_details ?? '[]', true);
        if (($itemDetails['type'] ?? null) !== 'event_ticket') {
            return response()->json(['message' => 'Order not eligible for attendee registration.'], 404);
        }

        $requiredAttendees = (int) ($detail?->quantity ?? 0);
        $this->ensureOrderAttendeePlaceholders($order, $requiredAttendees);

        $attendees = PlannerEventAttendee::query()
            ->where('planner_event_id', $order->event_id)
            ->where('order_id', $order->id)
            ->orderBy('seat_index')
            ->get();

        return response()->json([
            'event' => [
                'id' => $order->event?->id,
                'title' => $order->event?->title,
                'slug' => $order->event?->slug,
            ],
            'ticket' => [
                'id' => $order->ticket?->id,
                'name' => $order->ticket?->name,
            ],
            'summary' => [
                'required_attendees' => $requiredAttendees,
                'completed_attendees' => $attendees->where('profile_completed', true)->count(),
            ],
            'attendees' => $attendees->map(fn (PlannerEventAttendee $attendee) => [
                'id' => $attendee->id,
                'seat_index' => (int) $attendee->seat_index,
                'name' => $attendee->name,
                'email' => $attendee->email,
                'phone' => $attendee->phone,
                'status' => $attendee->status,
                'profile_completed' => (bool) $attendee->profile_completed,
            ])->values(),
        ], 200);
    }

    public function saveOrderAttendees(Request $request): JsonResponse
    {
        $authenticatedUser = $request->user();

        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer',
            'guest_id' => $authenticatedUser ? 'nullable' : 'required',
            'attendees' => 'required|array|min:1',
            'attendees.*.seat_index' => 'required|integer|min:1',
            'attendees.*.name' => 'required|string|max:255',
            'attendees.*.email' => 'required|email|max:255',
            'attendees.*.phone' => 'nullable|string|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $order = $this->resolveOrder($request, (int) $request->order_id);
        if (! $order || ! $order->event_id || ! $order->ticket_id) {
            return response()->json(['message' => 'Order not eligible for attendee registration.'], 404);
        }

        $requiredAttendees = (int) optional($order->details->first())->quantity;
        if ($requiredAttendees !== count($request->attendees)) {
            return response()->json([
                'errors' => [[
                    'code' => 'attendees',
                    'message' => 'Submit attendee details for each purchased ticket.',
                ]],
            ], 403);
        }

        DB::transaction(function () use ($request, $order, $authenticatedUser) {
            foreach ($request->attendees as $payload) {
                PlannerEventAttendee::query()->updateOrCreate(
                    [
                        'planner_event_id' => $order->event_id,
                        'planner_event_ticket_type_id' => $order->ticket_id,
                        'order_id' => $order->id,
                        'seat_index' => (int) $payload['seat_index'],
                    ],
                    [
                        'registered_by_user_id' => $authenticatedUser?->id,
                        'name' => trim((string) $payload['name']),
                        'email' => trim((string) $payload['email']),
                        'phone' => trim((string) ($payload['phone'] ?? '')) ?: null,
                        'status' => 'registered',
                        'profile_completed' => true,
                        'registration_completed_at' => now(),
                    ]
                );
            }
        });

        return $this->orderAttendees($request);
    }

    public function uploadSharedMedia(Request $request, PlannerEvent $event): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|integer',
            'attendee_email' => 'required|email',
            'attendee_name' => 'nullable|string|max:255',
            'caption' => 'nullable|string|max:255',
            'asset' => 'required|file|max:20480|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        if (! $event->shared_gallery_enabled || ! $event->allow_attendee_gallery_uploads) {
            return response()->json(['message' => 'Shared gallery uploads are disabled for this event.'], 403);
        }

        $attendee = PlannerEventAttendee::query()
            ->where('planner_event_id', $event->id)
            ->where('order_id', (int) $request->order_id)
            ->where('email', trim((string) $request->attendee_email))
            ->where('profile_completed', true)
            ->first();

        if (! $attendee) {
            return response()->json(['message' => 'A registered attendee with this order and email is required before uploading.'], 403);
        }

        $file = $request->file('asset');
        $fileName = Helpers::upload('planner-event-gallery/', $file->getClientOriginalExtension(), $file);
        $mediaType = str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image';

        $media = $event->media()->create([
            'planner_event_attendee_id' => $attendee->id,
            'uploaded_by_type' => 'attendee',
            'uploaded_by_name' => $request->attendee_name ?: $attendee->name,
            'uploaded_by_email' => $attendee->email,
            'file_name' => $fileName,
            'media_type' => $mediaType,
            'mime_type' => $file->getMimeType(),
            'caption' => $request->caption,
            'is_approved' => true,
        ]);

        return response()->json([
            'message' => 'Media uploaded successfully.',
            'data' => [
                'id' => $media->id,
                'media_type' => $media->media_type,
                'caption' => $media->caption,
                'file_url' => $media->file_url,
            ],
        ], 200);
    }

    public function contributeToGift(Request $request, PlannerEventGift $gift): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'nullable|integer',
            'attendee_email' => 'nullable|email',
            'contributor_name' => 'required|string|max:255',
            'contributor_email' => 'nullable|email|max:255',
            'amount' => 'nullable|numeric|min:0.01',
            'contribution_type' => 'required|in:full,partial',
            'note' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        if (! $gift->event?->gift_registry_enabled || $gift->status !== 'active') {
            return response()->json(['message' => 'This gift registry item is not accepting contributions.'], 403);
        }

        $remaining = $gift->remaining_amount;
        if ($remaining <= 0) {
            return response()->json(['message' => 'This gift has already been fully funded.'], 403);
        }

        $amount = $request->contribution_type === 'full' ? $remaining : min((float) $request->amount, $remaining);
        if ($amount <= 0) {
            return response()->json(['message' => 'Enter a valid contribution amount.'], 403);
        }

        $attendee = null;
        if ($request->filled('order_id') && $request->filled('attendee_email')) {
            $attendee = PlannerEventAttendee::query()
                ->where('planner_event_id', $gift->planner_event_id)
                ->where('order_id', (int) $request->order_id)
                ->where('email', trim((string) $request->attendee_email))
                ->first();
        }

        $contribution = PlannerEventGiftContribution::query()->create([
            'planner_event_gift_id' => $gift->id,
            'planner_event_attendee_id' => $attendee?->id,
            'order_id' => $request->filled('order_id') ? (int) $request->order_id : null,
            'contributor_name' => trim((string) $request->contributor_name),
            'contributor_email' => $request->contributor_email,
            'amount' => $amount,
            'status' => 'confirmed',
            'note' => $request->note,
        ]);

        $gift->increment('pledged_amount', $amount);
        if ($gift->fresh()->remaining_amount <= 0) {
            $gift->update(['status' => 'fulfilled']);
        }

        return response()->json([
            'message' => 'Gift contribution recorded successfully.',
            'data' => [
                'contribution_id' => $contribution->id,
                'amount' => $amount,
                'remaining_amount' => $gift->fresh()->remaining_amount,
                'progress_percentage' => $gift->fresh()->progress_percentage,
            ],
        ], 200);
    }

    public function nearby(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'location' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'radius_km' => 'nullable|numeric|min:1|max:500',
            'limit' => 'nullable|integer|min:1|max:20',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => Helpers::error_processor($validator)], 403);
        }

        $location = trim((string) $request->location);
        $latitude = $request->filled('latitude') ? (float) $request->latitude : null;
        $longitude = $request->filled('longitude') ? (float) $request->longitude : null;
        $radiusKm = $request->filled('radius_km') ? (float) $request->radius_km : 50;
        $limit = (int) ($request->input('limit', 8));

        $planners = Planner::query()
            ->marketplaceVisible()
            ->when($location !== '', function (Builder $query) use ($location) {
                $query->where(function (Builder $builder) use ($location) {
                    $builder->where('service_areas', 'like', '%' . $location . '%')
                        ->orWhere('address', 'like', '%' . $location . '%');
                });
            });

        $vendors = EventServiceVendor::query()
            ->where('is_active', true)
            ->when($location !== '', fn (Builder $query) => $query->where('service_location', 'like', '%' . $location . '%'));

        if ($latitude !== null && $longitude !== null) {
            $distanceExpression = 'ST_Distance_Sphere(point(longitude, latitude), point(?, ?)) / 1000';

            $planners->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select('planners.*')
                ->selectRaw($distanceExpression . ' as distance_km', [$longitude, $latitude])
                ->having('distance_km', '<=', $radiusKm)
                ->orderBy('distance_km');

            $vendors->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select('event_service_vendors.*')
                ->selectRaw($distanceExpression . ' as distance_km', [$longitude, $latitude])
                ->having('distance_km', '<=', $radiusKm)
                ->orderBy('distance_km');
        } else {
            $planners->orderByDesc('is_featured')->orderByDesc('rating');
            $vendors->orderByDesc('is_featured')->orderByDesc('rating');
        }

        return response()->json([
            'planners' => $planners->limit($limit)->get()->map(fn (Planner $planner) => [
                'id' => $planner->id,
                'slug' => $planner->slug,
                'display_name' => $planner->display_name,
                'service_areas' => $planner->service_areas_list,
                'rating' => (float) $planner->rating,
                'distance_km' => isset($planner->distance_km) ? round((float) $planner->distance_km, 2) : null,
            ])->values(),
            'vendors' => $vendors->limit($limit)->get()->map(fn (EventServiceVendor $vendor) => [
                'id' => $vendor->id,
                'vendor_name' => $vendor->vendor_name,
                'service_category' => $vendor->service_category_label,
                'service_location' => $vendor->service_location,
                'rating' => (float) $vendor->rating,
                'price_range_label' => $vendor->price_range_label,
                'distance_km' => isset($vendor->distance_km) ? round((float) $vendor->distance_km, 2) : null,
            ])->values(),
        ], 200);
    }

    private function resolveOrder(Request $request, int $orderId): ?Order
    {
        $authenticatedUser = $request->user();

        return Order::query()
            ->with(['details', 'event', 'ticket'])
            ->when($authenticatedUser, function (Builder $query) use ($authenticatedUser) {
                $query->where('is_guest', 0)->where('user_id', $authenticatedUser->id);
            }, function (Builder $query) use ($request) {
                $query->where('user_id', $request->guest_id);
            })
            ->find($orderId);
    }

    private function ensureOrderAttendeePlaceholders(Order $order, int $requiredAttendees): void
    {
        if ($requiredAttendees < 1 || ! $order->event_id || ! $order->ticket_id) {
            return;
        }

        $existingSeats = PlannerEventAttendee::query()
            ->where('planner_event_id', $order->event_id)
            ->where('order_id', $order->id)
            ->pluck('seat_index')
            ->filter()
            ->map(fn ($seatIndex) => (int) $seatIndex)
            ->all();

        for ($seatIndex = 1; $seatIndex <= $requiredAttendees; $seatIndex++) {
            if (in_array($seatIndex, $existingSeats, true)) {
                continue;
            }

            PlannerEventAttendee::query()->updateOrCreate(
                [
                    'planner_event_id' => $order->event_id,
                    'planner_event_ticket_type_id' => $order->ticket_id,
                    'order_id' => $order->id,
                    'seat_index' => $seatIndex,
                ],
                [
                    'name' => 'Ticket Holder ' . $seatIndex,
                    'email' => null,
                    'phone' => null,
                    'status' => 'invited',
                    'profile_completed' => false,
                    'registration_completed_at' => null,
                ]
            );
        }
    }
}