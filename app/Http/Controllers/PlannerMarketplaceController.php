<?php

namespace App\Http\Controllers;

use App\Models\EventServiceVendor;
use App\Models\Planner;
use App\Models\PlannerClient;
use App\Models\PlannerEvent;
use App\Models\PlannerHireRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PlannerMarketplaceController extends Controller
{
    public function index(Request $request)
    {
        $location = trim((string) $request->input('location', ''));
        $latitude = $request->filled('latitude') ? (float) $request->input('latitude') : null;
        $longitude = $request->filled('longitude') ? (float) $request->input('longitude') : null;
        $radiusKm = $request->filled('radius_km') ? (float) $request->input('radius_km') : 50;

        $planners = Planner::query()
            ->marketplaceVisible()
            ->withCount('reviews')
            ->withCount(['events', 'hireRequests'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($builder) use ($search) {
                    $builder->where('f_name', 'like', "%{$search}%")
                        ->orWhere('l_name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('bio', 'like', "%{$search}%")
                        ->orWhere('specialties', 'like', "%{$search}%")
                        ->orWhere('service_areas', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('specialty'), fn ($query) => $query->where('specialties', 'like', '%' . $request->specialty . '%'))
            ->when($request->filled('service_area'), fn ($query) => $query->where('service_areas', 'like', '%' . $request->service_area . '%'))
            ->when($request->filled('min_rating'), fn ($query) => $query->where('rating', '>=', (float) $request->min_rating))
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->orderByDesc('experience_years')
            ->paginate(12);

        [$nearbyPlanners, $nearbyVendors, $nearbyContext] = $this->nearbyDiscovery($location, $latitude, $longitude, $radiusKm);

        return view('planners.index', [
            'planners' => $planners,
            'specialties' => $this->extractFilterOptions('specialties'),
            'serviceAreas' => $this->extractFilterOptions('service_areas'),
            'nearbyPlanners' => $nearbyPlanners,
            'nearbyVendors' => $nearbyVendors,
            'nearbyContext' => $nearbyContext,
        ]);
    }

    public function show(string $slug)
    {
        $planner = Planner::query()
            ->marketplaceVisible()
            ->with([
                'portfolios',
                'reviews' => fn ($query) => $query->with('customer')->latest()->limit(6),
            ])
            ->withCount(['clients', 'events', 'hireRequests'])
            ->where('slug', $slug)
            ->firstOrFail();

        $similarPlanners = Planner::query()
            ->marketplaceVisible()
            ->where('id', '!=', $planner->id)
            ->withCount('reviews')
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->limit(3)
            ->get();

        return view('planners.show', compact('planner', 'similarPlanners'));
    }

    public function createHireRequest(Request $request, string $slug)
    {
        $planner = Planner::query()->marketplaceVisible()->where('slug', $slug)->firstOrFail();
        $customer = $this->currentCustomer();
        $existingEvents = $customer ? $this->existingCustomerEvents($planner, $customer->email) : collect();

        $prefill = $request->only([
            'contact_name',
            'contact_email',
            'contact_phone',
            'event_title',
            'event_type',
            'event_date',
            'location',
            'guest_capacity',
            'budget_amount',
            'message',
        ]);

        return view('planners.hire', compact('planner', 'customer', 'existingEvents', 'prefill'));
    }

    public function storeHireRequest(Request $request, string $slug): RedirectResponse
    {
        $planner = Planner::query()->marketplaceVisible()->where('slug', $slug)->firstOrFail();
        $customer = $this->currentCustomer();
        $existingEvents = $customer ? $this->existingCustomerEvents($planner, $customer->email) : collect();

        $validated = $request->validate([
            'existing_event_id' => 'nullable|integer',
            'contact_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'event_title' => 'required_without:existing_event_id|string|max:255',
            'event_type' => 'nullable|string|max:120',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'guest_capacity' => 'nullable|integer|min:1|max:500000',
            'budget_amount' => 'nullable|numeric|min:0|max:999999999.99',
            'message' => 'nullable|string|max:2000',
        ]);

        $plannerClient = null;
        $plannerEvent = null;

        if (!empty($validated['existing_event_id'])) {
            $plannerEvent = $existingEvents->firstWhere('id', (int) $validated['existing_event_id']);

            if (!$plannerEvent) {
                throw ValidationException::withMessages([
                    'existing_event_id' => 'Select a valid existing event for this planner.',
                ]);
            }

            $plannerClient = $plannerEvent->client;
        } else {
            $plannerClient = PlannerClient::firstOrCreate(
                [
                    'planner_id' => $planner->id,
                    'email' => $validated['contact_email'],
                ],
                [
                    'name' => $validated['contact_name'],
                    'phone' => $validated['contact_phone'] ?? null,
                    'company_name' => $customer?->f_name ? trim($customer->f_name . ' ' . $customer->l_name) : null,
                    'status' => 'lead',
                ]
            );

            $plannerClient->fill([
                'name' => $plannerClient->name ?: $validated['contact_name'],
                'phone' => $validated['contact_phone'] ?: $plannerClient->phone,
                'status' => $plannerClient->status ?: 'lead',
            ])->save();

            $plannerEvent = PlannerEvent::create([
                'planner_id' => $planner->id,
                'planner_client_id' => $plannerClient->id,
                'title' => $validated['event_title'],
                'event_type' => $validated['event_type'] ?? 'custom',
                'status' => 'lead',
                'event_date' => $validated['event_date'] ?? null,
                'location' => $validated['location'] ?? null,
                'guest_capacity' => $validated['guest_capacity'] ?? null,
                'budget_amount' => $validated['budget_amount'] ?? null,
                'notes' => $validated['message'] ?? null,
            ]);
        }

        PlannerHireRequest::create([
            'planner_id' => $planner->id,
            'user_id' => $customer?->id,
            'planner_client_id' => $plannerClient?->id,
            'planner_event_id' => $plannerEvent?->id,
            'status' => 'pending',
            'contact_name' => $validated['contact_name'],
            'contact_email' => $validated['contact_email'],
            'contact_phone' => $validated['contact_phone'] ?? null,
            'event_title' => $plannerEvent?->title ?? $validated['event_title'],
            'event_type' => $plannerEvent?->event_type ?? ($validated['event_type'] ?? null),
            'event_date' => $plannerEvent?->event_date ?? ($validated['event_date'] ?? null),
            'location' => $plannerEvent?->location ?? ($validated['location'] ?? null),
            'guest_capacity' => $plannerEvent?->guest_capacity ?? ($validated['guest_capacity'] ?? null),
            'budget_amount' => $plannerEvent?->budget_amount ?? ($validated['budget_amount'] ?? null),
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()
            ->route('planners.show', $planner->slug)
            ->with('planner_hire_success', 'Your planner request has been sent. The planner can now review your brief from their workspace.');
    }

    protected function extractFilterOptions(string $column): array
    {
        return Planner::query()
            ->marketplaceVisible()
            ->whereNotNull($column)
            ->pluck($column)
            ->flatMap(fn ($value) => preg_split('/\s*,\s*/', (string) $value))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    protected function currentCustomer(): ?User
    {
        return auth('customer')->user() ?? auth('web')->user();
    }

    protected function existingCustomerEvents(Planner $planner, string $email)
    {
        return PlannerEvent::query()
            ->with('client')
            ->where('planner_id', $planner->id)
            ->whereHas('client', fn ($query) => $query->where('email', $email))
            ->latest('event_date')
            ->get();
    }

    protected function nearbyDiscovery(?string $location, ?float $latitude, ?float $longitude, float $radiusKm): array
    {
        $hasCoordinates = $latitude !== null && $longitude !== null;
        $hasLocation = $location !== '';

        if (! $hasCoordinates && ! $hasLocation) {
            return [collect(), collect(), null];
        }

        $nearbyPlanners = Planner::query()->marketplaceVisible();
        $nearbyVendors = EventServiceVendor::query()->where('is_active', true);

        if ($hasLocation) {
            $nearbyPlanners->where(function ($query) use ($location) {
                $query->where('service_areas', 'like', '%' . $location . '%')
                    ->orWhere('address', 'like', '%' . $location . '%')
                    ->orWhere('company_name', 'like', '%' . $location . '%')
                    ->orWhere('f_name', 'like', '%' . $location . '%')
                    ->orWhere('l_name', 'like', '%' . $location . '%');
            });

            $nearbyVendors->where(function ($query) use ($location) {
                $query->where('service_location', 'like', '%' . $location . '%')
                    ->orWhere('vendor_name', 'like', '%' . $location . '%')
                    ->orWhere('service_category', 'like', '%' . $location . '%');
            });
        }

        if ($hasCoordinates) {
            $distanceExpression = 'ST_Distance_Sphere(point(longitude, latitude), point(?, ?)) / 1000';

            $nearbyPlanners
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select('planners.*')
                ->selectRaw($distanceExpression . ' as distance_km', [$longitude, $latitude])
                ->having('distance_km', '<=', $radiusKm)
                ->orderBy('distance_km');

            $nearbyVendors
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->select('event_service_vendors.*')
                ->selectRaw($distanceExpression . ' as distance_km', [$longitude, $latitude])
                ->having('distance_km', '<=', $radiusKm)
                ->orderBy('distance_km');
        } else {
            $nearbyPlanners->orderByDesc('is_featured')->orderByDesc('rating');
            $nearbyVendors->orderByDesc('is_featured')->orderByDesc('rating');
        }

        return [
            $nearbyPlanners->limit(4)->get(),
            $nearbyVendors->limit(4)->get(),
            [
                'location' => $location,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'radius_km' => $radiusKm,
                'mode' => $hasCoordinates ? 'coordinates' : 'location',
            ],
        ];
    }
}