<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventServiceCategory;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventServiceCategoryController extends Controller
{
    public function index(Request $request)
    {
        $searchTerms = $request->filled('search') ? explode(' ', $request->search) : [];

        $categories = EventServiceCategory::query()
            ->withCount(['vendors', 'tasks'])
            ->when(count($searchTerms) > 0, function ($query) use ($searchTerms) {
                $query->where(function ($builder) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $builder->orWhere('name', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', "%{$term}%")
                            ->orWhere('description', 'like', "%{$term}%");
                    }
                });
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(config('default_pagination'));

        return view('admin-views.event-service-category.list', compact('categories'));
    }

    public function create()
    {
        return view('admin-views.event-service-category.form', [
            'category' => new EventServiceCategory(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        EventServiceCategory::create($this->validatePayload($request));

        Toastr::success('Service category created successfully');

        return redirect()->route('admin.users.event-service-category.list');
    }

    public function edit(EventServiceCategory $eventServiceCategory)
    {
        return view('admin-views.event-service-category.form', [
            'category' => $eventServiceCategory,
        ]);
    }

    public function update(Request $request, EventServiceCategory $eventServiceCategory): RedirectResponse
    {
        $eventServiceCategory->update($this->validatePayload($request, $eventServiceCategory));

        Toastr::success('Service category updated successfully');

        return redirect()->route('admin.users.event-service-category.list');
    }

    public function status(EventServiceCategory $eventServiceCategory, int $status): RedirectResponse
    {
        $eventServiceCategory->update([
            'is_active' => (bool) $status,
        ]);

        Toastr::success('Service category status updated');

        return back();
    }

    public function destroy(EventServiceCategory $eventServiceCategory): RedirectResponse
    {
        if ($eventServiceCategory->vendors()->exists() || $eventServiceCategory->tasks()->exists()) {
            Toastr::error('Remove or remap linked vendors and tasks before deleting this category');

            return back();
        }

        $eventServiceCategory->delete();

        Toastr::success('Service category deleted');

        return back();
    }

    private function validatePayload(Request $request, ?EventServiceCategory $category = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('event_service_categories', 'name')->ignore($category?->id)],
            'description' => 'nullable|string|max:2000',
            'sort_order' => 'nullable|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active', true);

        return $validated;
    }
}