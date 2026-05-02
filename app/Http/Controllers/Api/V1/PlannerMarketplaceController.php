<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Planner;
use Illuminate\Http\JsonResponse;

class PlannerMarketplaceController extends Controller
{
    public function featured(): JsonResponse
    {
        $planners = Planner::query()
            ->marketplaceVisible()
            ->withCount(['events', 'hireRequests'])
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->limit(6)
            ->get()
            ->map(function (Planner $planner) {
                return [
                    'id' => $planner->id,
                    'slug' => $planner->slug,
                    'display_name' => $planner->display_name,
                    'company_name' => $planner->company_name,
                    'bio' => $planner->bio,
                    'profile_image_url' => $planner->profile_image_url,
                    'rating' => $planner->rating,
                    'is_featured' => $planner->is_featured,
                    'experience_years' => $planner->experience_years,
                    'events_count' => $planner->events_count,
                    'hire_requests_count' => $planner->hire_requests_count,
                    'specialties_list' => $planner->specialties_list,
                    'service_areas_list' => $planner->service_areas_list,
                    'profile_url' => route('planners.show', $planner->slug),
                    'hire_url' => route('planners.hire.create', $planner->slug),
                ];
            })
            ->values();

        return response()->json($planners, 200);
    }
}