<?php

namespace App\Http\Controllers\Planner;

use App\Http\Controllers\Controller;
use App\Models\PlannerClient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $planner = auth('planner')->user();
        $searchTerms = $request->filled('search') ? explode(' ', $request->search) : [];

        $clients = PlannerClient::where('planner_id', $planner->id)
            ->when(count($searchTerms) > 0, function ($query) use ($searchTerms) {
                $query->where(function ($builder) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $builder->orWhere('name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%")
                            ->orWhere('company_name', 'like', "%{$term}%");
                    }
                });
            })
            ->latest()
            ->paginate(12);

        return view('planner-views.clients.index', compact('clients', 'planner'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'company_name' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['planner_id'] = auth('planner')->id();
        PlannerClient::create($validated);

        return back();
    }
}