<?php

namespace App\Http\Controllers;

use App\Models\EventServiceVendor;
use App\Models\Planner;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MarketplaceReviewController extends Controller
{
    public function store(Request $request, string $type, int $id): RedirectResponse
    {
        $user = auth('customer')->user() ?? auth('web')->user();
        abort_unless($user, 403);

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $reviewable = $this->resolveReviewable($type, $id);

        $review = Review::query()
            ->where('user_id', $user->id)
            ->where('reviewable_type', $type)
            ->where('reviewable_id', $reviewable->getKey())
            ->first() ?? new Review();

        $review->user_id = $user->id;
        $review->reviewable_type = $type;
        $review->reviewable_id = $reviewable->getKey();
        $review->item_id = null;
        $review->item_campaign_id = null;
        $review->module_id = null;
        $review->order_id = null;
        $review->store_id = $type === 'vendor' ? $reviewable->vendor?->store?->id : null;
        $review->rating = $validated['rating'];
        $review->comment = $validated['comment'] ?? null;
        $review->status = 1;
        $review->save();

        $averageRating = (float) $reviewable->reviews()->avg('rating');
        $reviewable->update(['rating' => round($averageRating, 2)]);

        return back()->with('success', 'Your review has been saved successfully.');
    }

    private function resolveReviewable(string $type, int $id): EventServiceVendor|Planner
    {
        return match ($type) {
            'vendor' => EventServiceVendor::query()->where('is_active', true)->findOrFail($id),
            'planner' => Planner::query()->marketplaceVisible()->findOrFail($id),
            default => abort(404),
        };
    }
}