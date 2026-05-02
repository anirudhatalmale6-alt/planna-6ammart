<?php

namespace Tests\Feature;

use App\Http\Controllers\MarketplaceReviewController;
use App\Models\EventServiceVendor;
use App\Models\Planner;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Tests\TestCase;

class MarketplaceReviewSubmissionTest extends TestCase
{
    public function test_customer_can_submit_a_planner_review(): void
    {
        $suffix = Str::lower(Str::random(10));
        $customer = User::factory()->create([
            'email' => 'planner-review-' . $suffix . '@example.com',
            'phone' => '+1500' . random_int(100000, 999999),
            'status' => 1,
            'is_email_verified' => 1,
            'is_phone_verified' => 1,
        ]);

        $planner = Planner::query()->create([
            'f_name' => 'Review',
            'l_name' => 'Planner',
            'company_name' => 'Review Planner Co ' . $suffix,
            'slug' => 'review-planner-co-' . $suffix,
            'phone' => '+1202' . random_int(1000000, 9999999),
            'email' => 'review.planner.' . $suffix . '@example.com',
            'password' => bcrypt('Password123!'),
            'bio' => 'Planner used for marketplace review feature tests.',
            'experience_years' => 4,
            'status' => 1,
        ]);

        try {
            $this->actingAs($customer, 'web');

            $request = Request::create('/reviews/planner/' . $planner->id, 'POST', [
                'rating' => 5,
                'comment' => 'Planner review from feature test.',
            ]);
            $request->setUserResolver(fn () => auth('web')->user());

            $response = $this->app->make(MarketplaceReviewController::class)->store($request, 'planner', $planner->id);

            $this->assertSame(302, $response->getStatusCode());

            $planner->refresh();

            $this->assertDatabaseHas('reviews', [
                'user_id' => $customer->id,
                'reviewable_type' => 'planner',
                'reviewable_id' => $planner->id,
                'comment' => 'Planner review from feature test.',
                'rating' => 5,
            ]);
            $this->assertSame('5.00', $planner->rating);
            $this->assertSame('planner-' . $planner->id, Review::query()->where('reviewable_type', 'planner')->where('reviewable_id', $planner->id)->value('review_id'));
        } finally {
            Review::query()->where('reviewable_type', 'planner')->where('reviewable_id', $planner->id)->delete();
            $planner->delete();
            $customer->delete();
        }
    }

    public function test_customer_can_submit_a_vendor_review(): void
    {
        $suffix = Str::lower(Str::random(10));
        $customer = User::factory()->create([
            'email' => 'vendor-review-' . $suffix . '@example.com',
            'phone' => '+1600' . random_int(100000, 999999),
            'status' => 1,
            'is_email_verified' => 1,
            'is_phone_verified' => 1,
        ]);

        $vendor = EventServiceVendor::query()->create([
            'service_category' => 'Photographer',
            'vendor_name' => 'Feature Test Vendor ' . $suffix,
            'slug' => 'feature-test-vendor-' . $suffix,
            'short_description' => 'Vendor used for marketplace review feature tests.',
            'minimum_price' => 100000,
            'maximum_price' => 250000,
            'rating' => 0,
            'is_active' => true,
        ]);

        try {
            $this->actingAs($customer, 'web');

            $request = Request::create('/reviews/vendor/' . $vendor->id, 'POST', [
                'rating' => 4,
                'comment' => 'Vendor review from feature test.',
            ]);
            $request->setUserResolver(fn () => auth('web')->user());

            $response = $this->app->make(MarketplaceReviewController::class)->store($request, 'vendor', $vendor->id);

            $this->assertSame(302, $response->getStatusCode());

            $vendor->refresh();

            $this->assertDatabaseHas('reviews', [
                'user_id' => $customer->id,
                'reviewable_type' => 'vendor',
                'reviewable_id' => $vendor->id,
                'comment' => 'Vendor review from feature test.',
                'rating' => 4,
            ]);
            $this->assertSame('4.00', $vendor->rating);
            $this->assertSame('vendor-' . $vendor->id, Review::query()->where('reviewable_type', 'vendor')->where('reviewable_id', $vendor->id)->value('review_id'));
        } finally {
            Review::query()->where('reviewable_type', 'vendor')->where('reviewable_id', $vendor->id)->delete();
            $vendor->delete();
            $customer->delete();
        }
    }
}