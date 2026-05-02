<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventServiceCategory;
use App\Models\EventServiceVendor;
use App\Models\Vendor;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventServiceVendorController extends Controller
{
    public function index(Request $request)
    {
        $searchTerms = $request->filled('search') ? explode(' ', $request->search) : [];
        $categories = $this->categories();

        $vendors = EventServiceVendor::with(['vendor.store', 'category'])
            ->when($request->filled('category') && $categories->pluck('id')->contains((int) $request->category), function ($query) use ($request) {
                $query->where('event_service_category_id', (int) $request->category);
            })
            ->when($request->filled('status') && in_array($request->status, ['active', 'inactive'], true), function ($query) use ($request) {
                $query->where('is_active', $request->status === 'active');
            })
            ->when(count($searchTerms) > 0, function ($query) use ($searchTerms) {
                $query->where(function ($builder) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $builder->orWhere('vendor_name', 'like', "%{$term}%")
                            ->orWhere('service_category', 'like', "%{$term}%")
                            ->orWhere('contact_email', 'like', "%{$term}%")
                            ->orWhere('contact_phone', 'like', "%{$term}%")
                            ->orWhere('service_location', 'like', "%{$term}%");
                    }
                });
            })
            ->latest()
            ->paginate(config('default_pagination'));

        return view('admin-views.event-service-vendor.list', compact('vendors', 'categories'));
    }

    public function create()
    {
        return view('admin-views.event-service-vendor.form', [
            'catalogVendor' => new EventServiceVendor(),
            'categories' => $this->categories(),
            'existingVendors' => $this->existingVendors(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['is_featured'] = $request->boolean('is_featured');

        EventServiceVendor::create($validated);

        Toastr::success('Event vendor catalog entry created successfully');

        return redirect()->route('admin.users.event-service-vendor.list');
    }

    public function edit(EventServiceVendor $eventServiceVendor)
    {
        return view('admin-views.event-service-vendor.form', [
            'catalogVendor' => $eventServiceVendor,
            'categories' => $this->categories(),
            'existingVendors' => $this->existingVendors(),
        ]);
    }

    public function view(EventServiceVendor $eventServiceVendor)
    {
        $eventServiceVendor->load([
            'category',
            'vendor.store',
            'assignments.category',
            'assignments.task',
            'assignments.event.planner',
            'assignments.event.client',
        ]);

        $assignmentCounts = [
            'total' => $eventServiceVendor->assignments->count(),
            'shortlisted' => $eventServiceVendor->assignments->where('status', 'shortlisted')->count(),
            'booked' => $eventServiceVendor->assignments->where('status', 'booked')->count(),
            'completed' => $eventServiceVendor->assignments->where('status', 'completed')->count(),
        ];

        return view('admin-views.event-service-vendor.view', compact('eventServiceVendor', 'assignmentCounts'));
    }

    public function update(Request $request, EventServiceVendor $eventServiceVendor): RedirectResponse
    {
        $validated = $this->validatePayload($request);
        $validated['is_active'] = $request->boolean('is_active', $eventServiceVendor->is_active);
        $validated['is_featured'] = $request->boolean('is_featured');

        $eventServiceVendor->update($validated);

        Toastr::success('Event vendor catalog entry updated successfully');

        return redirect()->route('admin.users.event-service-vendor.list');
    }

    public function status(EventServiceVendor $eventServiceVendor, int $status): RedirectResponse
    {
        $eventServiceVendor->update([
            'is_active' => (bool) $status,
        ]);

        Toastr::success('Event vendor status updated');

        return back();
    }

    public function destroy(EventServiceVendor $eventServiceVendor): RedirectResponse
    {
        $eventServiceVendor->delete();

        Toastr::success('Event vendor catalog entry deleted');

        return back();
    }

    private function validatePayload(Request $request): array
    {
        $validated = $request->validate([
            'vendor_id' => ['nullable', Rule::exists('vendors', 'id')],
            'event_service_category_id' => ['required', Rule::exists('event_service_categories', 'id')],
            'vendor_name' => 'required|string|max:255',
            'short_description' => 'nullable|string|max:2000',
            'minimum_price' => 'required|numeric|min:0',
            'maximum_price' => 'required|numeric|gte:minimum_price',
            'rating' => 'required|numeric|min:0|max:5',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
            'service_location' => 'nullable|string|max:255',
        ]);

        $category = EventServiceCategory::findOrFail($validated['event_service_category_id']);

        return $validated + [
            'service_category' => $category->name,
        ];
    }

    private function existingVendors()
    {
        return Vendor::with('store')->orderBy('f_name')->limit(250)->get();
    }

    private function categories()
    {
        return EventServiceCategory::query()->orderBy('sort_order')->orderBy('name')->get();
    }
}