<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\EventServiceCategory;
use App\Models\EventServiceVendor;
use App\Models\PrivateEventPlan;
use App\Support\EventPlanningBlueprint;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PrivateEventPlanningController extends Controller
{
    private const STATUS_OPTIONS = ['not-done', 'shortlisted', 'booked', 'done'];

    public function board(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'plan_ref' => 'nullable|string|max:32',
            'event_type' => ['nullable', Rule::in(array_keys(EventPlanningBlueprint::eventTypeOptions()))],
            'location' => 'nullable|string|max:255',
            'budget_amount' => 'nullable|numeric|min:0|max:9999999999.99',
            'guest_capacity' => 'nullable|integer|min:1|max:100000',
            'event_title' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $plan = $request->filled('plan_ref')
            ? PrivateEventPlan::query()->where('reference', $request->input('plan_ref'))->first()
            : null;
        $brief = array_merge($plan?->brief ?? [], array_filter([
            'event_type' => $request->input('event_type'),
            'location' => $request->input('location'),
            'budget_amount' => $request->input('budget_amount'),
            'guest_capacity' => $request->input('guest_capacity'),
            'event_title' => $request->input('event_title'),
        ], fn ($value) => $value !== null && $value !== ''));

        $eventType = (string) ($brief['event_type'] ?? 'private');
        $location = trim((string) ($brief['location'] ?? ''));
        $budgetAmount = isset($brief['budget_amount']) && $brief['budget_amount'] !== '' ? (float) $brief['budget_amount'] : null;
        $templates = EventPlanningBlueprint::tasksFor($eventType);
        $categoryNames = collect($templates)->pluck('category')->filter()->unique()->values();
        $categories = EventServiceCategory::query()
            ->where('is_active', true)
            ->whereIn('name', $categoryNames)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->keyBy('name');

        $savedStatuses = collect($plan?->statuses ?? []);
        $rows = collect($templates)->map(function (array $template, int $index) use ($categories, $location, $budgetAmount, $savedStatuses) {
            $category = $categories->get($template['category']);
            $vendors = $this->vendorsForCategory($category, $template['category'], $location, $budgetAmount);
            $minimumPrice = $vendors->min('minimum_price');
            $maximumPrice = $vendors->max('maximum_price');
            $rowId = Str::slug($template['name']) . '-' . $index;

            return [
                'id' => $rowId,
                'item' => $template['category'],
                'task_name' => $template['name'],
                'description' => $template['description'],
                'category' => [
                    'id' => $category?->id,
                    'name' => $category?->name ?: $template['category'],
                    'slug' => $category?->slug ?: Str::slug($template['category']),
                ],
                'vendor_count' => $vendors->count(),
                'vendor_price_range' => [
                    'min' => $minimumPrice !== null ? (float) $minimumPrice : null,
                    'max' => $maximumPrice !== null ? (float) $maximumPrice : null,
                    'label' => $minimumPrice !== null && $maximumPrice !== null
                        ? 'N' . number_format((float) $minimumPrice, 0) . ' - N' . number_format((float) $maximumPrice, 0)
                        : 'No matching vendors',
                ],
                'status' => $savedStatuses->get($rowId, 'not-done'),
            ];
        })->values();

        return response()->json([
            'plan_reference' => $plan?->reference,
            'event_type' => $eventType,
            'event_type_label' => EventPlanningBlueprint::eventTypeOptions()[$eventType] ?? EventPlanningBlueprint::eventTypeOptions()['private'],
            'location' => $location,
            'budget_amount' => $budgetAmount,
            'guest_capacity' => isset($brief['guest_capacity']) && $brief['guest_capacity'] !== '' ? (int) $brief['guest_capacity'] : null,
            'event_title' => $brief['event_title'] ?? null,
            'rows' => $rows,
        ], 200);
    }

    public function storePlan(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'event_type' => ['nullable', Rule::in(array_keys(EventPlanningBlueprint::eventTypeOptions()))],
            'location' => 'nullable|string|max:255',
            'budget_amount' => 'nullable|numeric|min:0|max:9999999999.99',
            'guest_capacity' => 'nullable|integer|min:1|max:100000',
            'event_title' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $brief = [
            'event_type' => (string) $request->input('event_type', 'private'),
            'location' => trim((string) $request->input('location', '')),
            'budget_amount' => $request->input('budget_amount'),
            'guest_capacity' => $request->input('guest_capacity'),
            'event_title' => $request->input('event_title'),
        ];

        $plan = PrivateEventPlan::query()->create([
            'reference' => $this->generatePlanReference(),
            'event_type' => $brief['event_type'],
            'brief' => $brief,
            'statuses' => $this->defaultStatusesFor($brief['event_type']),
        ]);

        return response()->json([
            'plan_reference' => $plan->reference,
            'brief' => $plan->brief,
            'statuses' => $plan->statuses,
        ], 201);
    }

    public function updateStatuses(Request $request, string $reference): JsonResponse
    {
        $validator = Validator::make(array_merge($request->all(), ['reference' => $reference]), [
            'reference' => 'required|string|max:32',
            'statuses' => 'required|array',
            'statuses.*' => ['required', Rule::in(self::STATUS_OPTIONS)],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $plan = PrivateEventPlan::query()->where('reference', $reference)->firstOrFail();
        $allowedStatuses = collect($this->defaultStatusesFor($plan->event_type))->keys();
        $statuses = collect($request->input('statuses', []))
            ->only($allowedStatuses)
            ->all();

        $plan->update([
            'statuses' => array_merge($this->defaultStatusesFor($plan->event_type), $statuses),
        ]);

        return response()->json([
            'plan_reference' => $plan->reference,
            'statuses' => $plan->statuses,
        ], 200);
    }

    public function vendors(Request $request, string $slug): JsonResponse
    {
        $validator = Validator::make(array_merge($request->all(), ['slug' => $slug]), [
            'slug' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'budget_amount' => 'nullable|numeric|min:0|max:9999999999.99',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $location = trim((string) $request->input('location', ''));
        $budgetAmount = $request->filled('budget_amount') ? (float) $request->input('budget_amount') : null;
        $category = EventServiceCategory::query()->where('slug', $slug)->first();
        $categoryName = $category?->name ?: Str::of($slug)->replace('-', ' ')->title()->toString();
        $vendors = $this->vendorsForCategory($category, $categoryName, $location, $budgetAmount)
            ->sortBy('minimum_price')
            ->values()
            ->map(function (EventServiceVendor $vendor) {
                return [
                    'id' => $vendor->id,
                    'vendor_name' => $vendor->vendor_name,
                    'short_description' => $vendor->short_description,
                    'service_location' => $vendor->service_location,
                    'contact_email' => $vendor->contact_email,
                    'contact_phone' => $vendor->contact_phone,
                    'rating' => (float) $vendor->rating,
                    'minimum_price' => (float) $vendor->minimum_price,
                    'maximum_price' => (float) $vendor->maximum_price,
                    'price_range_label' => $vendor->price_range_label,
                    'service_category' => $vendor->service_category_label,
                ];
            });

        return response()->json([
            'category' => [
                'id' => $category?->id,
                'name' => $categoryName,
                'slug' => $slug,
            ],
            'location' => $location,
            'budget_amount' => $budgetAmount,
            'vendors' => $vendors,
        ], 200);
    }

    private function vendorsForCategory(?EventServiceCategory $category, string $categoryName, string $location, ?float $budgetAmount): Collection
    {
        return EventServiceVendor::query()
            ->with('category')
            ->where('is_active', true)
            ->when($category, function (Builder $query) use ($category) {
                $query->where('event_service_category_id', $category->id);
            }, function (Builder $query) use ($categoryName) {
                $query->where(function (Builder $builder) use ($categoryName) {
                    $builder->where('service_category', $categoryName)
                        ->orWhereHas('category', function (Builder $categoryQuery) use ($categoryName) {
                            $categoryQuery->where('name', $categoryName);
                        });
                });
            })
            ->when($location !== '', function (Builder $query) use ($location) {
                $query->where('service_location', 'like', '%' . $location . '%');
            })
            ->when($budgetAmount !== null && $budgetAmount > 0, function (Builder $query) use ($budgetAmount) {
                $query->where('minimum_price', '<=', $budgetAmount);
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->orderBy('minimum_price')
            ->get();
    }

    private function defaultStatusesFor(string $eventType): array
    {
        return collect(EventPlanningBlueprint::tasksFor($eventType))
            ->values()
            ->mapWithKeys(function (array $template, int $index) {
                return [Str::slug($template['name']) . '-' . $index => 'not-done'];
            })
            ->all();
    }

    private function generatePlanReference(): string
    {
        do {
            $reference = Str::lower(Str::random(12));
        } while (PrivateEventPlan::query()->where('reference', $reference)->exists());

        return $reference;
    }
}