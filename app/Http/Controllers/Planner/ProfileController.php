<?php

namespace App\Http\Controllers\Planner;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\PlannerPortfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function onboarding()
    {
        return view('planner-views.profile.onboarding', ['planner' => auth('planner')->user()]);
    }

    public function completeOnboarding(Request $request): RedirectResponse
    {
        $planner = auth('planner')->user();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30|unique:planners,phone,' . $planner->id,
            'address' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'bio' => 'nullable|string|max:2000',
            'slug' => 'nullable|string|max:255|unique:planners,slug,' . $planner->id,
            'specialties' => 'nullable|string|max:1000',
            'service_areas' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|string|max:1000',
        ]);

        $validated['slug'] = $request->filled('slug') ? Str::slug($request->slug) : null;
        $validated['onboarding_completed_at'] = now();
        $planner->update($validated);

        return redirect()->route('planner.dashboard');
    }

    public function settings()
    {
        return view('planner-views.profile.settings', ['planner' => auth('planner')->user()]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $planner = auth('planner')->user();

        $validated = $request->validate([
            'f_name' => 'required|string|max:255',
            'l_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:planners,email,' . $planner->id,
            'phone' => 'required|string|max:30|unique:planners,phone,' . $planner->id,
            'address' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'experience_years' => 'nullable|integer|min:0|max:60',
            'bio' => 'nullable|string|max:2000',
            'slug' => 'nullable|string|max:255|unique:planners,slug,' . $planner->id,
            'specialties' => 'nullable|string|max:1000',
            'service_areas' => 'nullable|string|max:1000',
            'profile_image' => 'nullable|string|max:1000',
            'cover_image' => 'nullable|string|max:1000',
        ]);

        $validated['slug'] = $request->filled('slug') ? Str::slug($request->slug) : null;
        $planner->update($validated);

        return back();
    }

    public function submitKyc(Request $request): RedirectResponse
    {
        $planner = auth('planner')->user();
        $existingDocuments = $planner->kyc_documents ?? [];

        $validated = $request->validate([
            'identity_type' => 'required|string|max:255',
            'identity_number' => 'required|string|max:255',
            'kyc_documents.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'delete_kyc_documents.*' => 'nullable|string',
        ]);

        $documents = $this->storeKycDocuments($request, $existingDocuments);

        if ($documents === []) {
            return back()
                ->withErrors(['kyc_documents' => 'Upload at least one KYC document before submitting.'])
                ->withInput();
        }

        $planner->update([
            'identity_type' => $validated['identity_type'],
            'identity_number' => $validated['identity_number'],
            'kyc_documents' => $documents,
            'kyc_status' => 'pending',
            'kyc_submitted_at' => now(),
            'kyc_verified_at' => null,
            'kyc_notes' => null,
        ]);

        $this->deleteRemovedKycDocuments($existingDocuments, $documents);

        return back()->with('success', 'KYC documents submitted successfully.');
    }

    public function storePortfolio(Request $request): RedirectResponse
    {
        $planner = auth('planner')->user();

        $validated = $request->validate([
            'media' => 'required|array|min:1',
            'media.*' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,avi,webm|max:20480',
            'description' => 'nullable|string|max:1000',
        ]);

        foreach ((array) $request->file('media', []) as $media) {
            if (!$media) {
                continue;
            }

            PlannerPortfolio::create([
                'planner_id' => $planner->id,
                'media_url' => 'planner/portfolio/' . Helpers::upload('planner/portfolio/', $media->getClientOriginalExtension(), $media),
                'description' => $validated['description'] ?? null,
            ]);
        }

        return back()->with('success', 'Gallery item(s) added successfully.');
    }

    public function destroyPortfolio(PlannerPortfolio $plannerPortfolio): RedirectResponse
    {
        abort_unless($plannerPortfolio->planner_id === auth('planner')->id(), 403);

        $mediaPath = ltrim((string) $plannerPortfolio->media_url, '/');
        $directory = trim(dirname($mediaPath), './\\');
        $filename = basename($mediaPath);

        if ($directory !== '' && $filename !== '' && $filename !== '.' && $filename !== '..') {
            Helpers::check_and_delete($directory . '/', $filename);
        }

        $plannerPortfolio->delete();

        return back()->with('success', 'Portfolio item removed successfully.');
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
}