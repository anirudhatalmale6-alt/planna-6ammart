<?php

namespace App\Http\Controllers\Admin;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Planner;
use App\Models\User;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PlannerController extends Controller
{
    public function index(Request $request)
    {
        $searchTerms = $request->filled('search') ? explode(' ', $request->search) : [];

        $planners = Planner::with('user')
            ->when(count($searchTerms) > 0, function ($query) use ($searchTerms) {
                $query->where(function ($builder) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $builder->orWhere('f_name', 'like', "%{$term}%")
                            ->orWhere('l_name', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%")
                            ->orWhere('phone', 'like', "%{$term}%")
                            ->orWhere('company_name', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', "%{$term}%")
                            ->orWhere('specialties', 'like', "%{$term}%")
                            ->orWhere('service_areas', 'like', "%{$term}%");
                    }
                });
            })
            ->when($request->filled('status') && in_array($request->status, ['active', 'inactive'], true), function ($query) use ($request) {
                $query->where('status', $request->status === 'active');
            })
            ->latest()
            ->paginate(config('default_pagination'));

        return view('admin-views.planner.list', compact('planners'));
    }

    public function create()
    {
        $planner = new Planner();
        $customers = User::orderBy('f_name')->limit(200)->get();

        return view('admin-views.planner.form', compact('planner', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:planners,email',
            'phone' => 'nullable|string|max:30|unique:planners,phone',
            'password' => 'required|string|min:8|confirmed',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|boolean',
            'slug' => 'nullable|string|max:255|unique:planners,slug',
            'specialties' => 'nullable|string|max:1000',
            'service_areas' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|string|max:1000',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable|boolean',
            'bio' => 'nullable|string|max:2000',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'identity_type' => 'nullable|string|max:255',
            'identity_number' => 'nullable|string|max:255',
            'kyc_status' => 'nullable|in:not_submitted,pending,approved,rejected',
            'kyc_notes' => 'nullable|string|max:2000',
            'kyc_documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_email_verified'] = true;
        $validated['slug'] = $request->filled('slug') ? Str::slug($request->slug) : null;
        $validated['kyc_status'] = $request->input('kyc_status', 'not_submitted');
        $validated['kyc_documents'] = $this->storeKycDocuments($request, []);

        if ($this->hasKycSubmissionData($validated)) {
            $validated['kyc_submitted_at'] = now();
        }

        if ($validated['kyc_status'] === 'approved') {
            $validated['kyc_verified_at'] = now();
        }

        Planner::create($validated);

        Toastr::success('Planner created successfully');
        return redirect()->route('admin.users.planner.list');
    }

    public function edit(Planner $planner)
    {
        $customers = User::orderBy('f_name')->limit(200)->get();

        return view('admin-views.planner.form', compact('planner', 'customers'));
    }

    public function update(Request $request, Planner $planner)
    {
        $existingDocuments = $planner->kyc_documents ?? [];

        $validated = $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:planners,email,' . $planner->id,
            'phone' => 'nullable|string|max:30|unique:planners,phone,' . $planner->id,
            'password' => 'nullable|string|min:8|confirmed',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|boolean',
            'slug' => 'nullable|string|max:255|unique:planners,slug,' . $planner->id,
            'specialties' => 'nullable|string|max:1000',
            'service_areas' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|string|max:1000',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_featured' => 'nullable|boolean',
            'bio' => 'nullable|string|max:2000',
            'website' => 'nullable|url|max:255',
            'address' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'identity_type' => 'nullable|string|max:255',
            'identity_number' => 'nullable|string|max:255',
            'kyc_status' => 'nullable|in:not_submitted,pending,approved,rejected',
            'kyc_notes' => 'nullable|string|max:2000',
            'kyc_documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'delete_kyc_documents.*' => 'nullable|string',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['slug'] = $request->filled('slug') ? Str::slug($request->slug) : null;
        $validated['kyc_status'] = $request->input('kyc_status', $planner->kyc_status ?: 'not_submitted');
        $validated['kyc_documents'] = $this->storeKycDocuments($request, $existingDocuments);

        if ($this->hasKycSubmissionData($validated)) {
            $validated['kyc_submitted_at'] = $planner->kyc_submitted_at ?? now();
        } elseif ($validated['kyc_status'] === 'not_submitted') {
            $validated['kyc_submitted_at'] = null;
        }

        if ($validated['kyc_status'] === 'approved') {
            $validated['kyc_verified_at'] = $planner->kyc_verified_at ?? now();
        } else {
            $validated['kyc_verified_at'] = null;
        }

        $planner->update($validated);
        $this->deleteRemovedKycDocuments($existingDocuments, $validated['kyc_documents']);

        Toastr::success('Planner updated successfully');
        return redirect()->route('admin.users.planner.list');
    }

    public function status(Planner $planner, int $status)
    {
        $planner->status = (bool) $status;
        if (!$planner->status) {
            $planner->is_logged_in = false;
            $planner->login_remember_token = null;
        }
        $planner->save();

        Toastr::success('Planner status updated');
        return back();
    }

    public function view(Planner $planner)
    {
        $planner->load(['user', 'clients', 'events', 'hireRequests']);

        return view('admin-views.planner.view', compact('planner'));
    }

    public function reviewKyc(Request $request, Planner $planner)
    {
        $validated = $request->validate([
            'action' => 'required|in:approved,rejected',
            'kyc_notes' => 'nullable|string|max:2000',
        ]);

        if ($validated['action'] === 'approved' && empty($planner->kyc_documents)) {
            Toastr::error('Upload or submit KYC documents before approving this planner.');
            return back()
                ->withInput()
                ->with('kyc_banner_type', 'danger')
                ->with('kyc_banner_message', 'Upload or submit KYC documents before approving this planner.');
        }

        if ($validated['action'] === 'rejected' && blank($validated['kyc_notes'] ?? null)) {
            Toastr::error('Add a rejection reason before rejecting this planner.');
            return back()
                ->withInput()
                ->with('kyc_banner_type', 'danger')
                ->with('kyc_banner_message', 'Add a rejection reason before rejecting this planner.');
        }

        $planner->update([
            'kyc_status' => $validated['action'],
            'kyc_notes' => $validated['kyc_notes'] ?? null,
            'kyc_submitted_at' => $planner->kyc_submitted_at ?? now(),
            'kyc_verified_at' => $validated['action'] === 'approved' ? now() : null,
        ]);

        $bannerMessage = $validated['action'] === 'approved'
            ? 'Planner KYC approved successfully.'
            : 'Planner KYC rejected successfully.';

        Toastr::success($bannerMessage);

        return back()
            ->with('kyc_banner_type', $validated['action'] === 'approved' ? 'success' : 'danger')
            ->with('kyc_banner_message', $bannerMessage);
    }

    private function storeKycDocuments(Request $request, array $existingDocuments): array
    {
        $documents = $this->removeDeletedKycDocuments($existingDocuments, (array) $request->input('delete_kyc_documents', []));

        foreach ((array) $request->file('kyc_documents', []) as $document) {
            if (!$document) {
                continue;
            }

            $documents[] = 'planner/kyc/' . Helpers::upload('planner/kyc/', $document->getClientOriginalExtension(), $document);
        }

        return array_values(array_unique($documents));
    }

    private function removeDeletedKycDocuments(array $existingDocuments, array $deletedDocuments): array
    {
        if ($deletedDocuments === []) {
            return $existingDocuments;
        }

        return array_values(array_filter(
            $existingDocuments,
            fn ($document) => !in_array($document, $deletedDocuments, true)
        ));
    }

    private function deleteRemovedKycDocuments(array $existingDocuments, array $updatedDocuments): void
    {
        $deletedDocuments = array_values(array_diff($existingDocuments, $updatedDocuments));

        if ($deletedDocuments === []) {
            return;
        }

        $this->deleteKycDocumentsFromStorage($deletedDocuments);
    }

    private function deleteKycDocumentsFromStorage(array $documents): void
    {
        foreach ($documents as $document) {
            if (!$document || Str::startsWith($document, ['http://', 'https://'])) {
                continue;
            }

            $relativePath = ltrim((string) $document, '/');
            $directory = trim(dirname($relativePath), './\\');
            $filename = basename($relativePath);

            if ($directory === '' || $filename === '' || $filename === '.' || $filename === '..') {
                continue;
            }

            Helpers::check_and_delete($directory . '/', $filename);
        }
    }

    private function hasKycSubmissionData(array $validated): bool
    {
        return !empty($validated['identity_type'])
            || !empty($validated['identity_number'])
            || !empty($validated['kyc_documents']);
    }
}