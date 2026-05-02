<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\EventServiceVendor;
use App\Models\PlannerEventComment;
use App\Models\PlannerEventMilestone;
use App\Models\PlannerEventOwner;
use App\Models\PlannerEventTask;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventOwnerController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = auth('customer')->user() ?? auth('web')->user();
        abort_unless($user instanceof User, 403);

        PlannerEventOwner::query()
            ->whereNull('user_id')
            ->where('email', $user->email)
            ->update([
                'user_id' => $user->id,
                'status' => 'active',
                'accepted_at' => now(),
            ]);

        $owners = PlannerEventOwner::with([
            'event.planner',
            'event.client',
            'event.owners',
            'event.milestones.tasks',
            'event.ticketTypes',
            'event.attendees',
            'event.vendorAssignments',
        ])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->latest()
            ->get();

        return view('event-owner.dashboard', compact('owners', 'user'));
    }

    public function show(PlannerEventOwner $owner): View
    {
        $user = auth('customer')->user() ?? auth('web')->user();
        abort_unless($user instanceof User, 403);
        abort_unless($owner->user_id === $user->id || $owner->email === $user->email, 403);

        $owner->load([
            'event.planner',
            'event.client',
            'event.owners',
            'event.milestones.approver',
            'event.milestones.comments.attachments',
            'event.milestones.comments.owner',
            'event.milestones.tasks.approver',
            'event.milestones.tasks.comments.attachments',
            'event.milestones.tasks.comments.owner',
            'event.packages',
            'event.ticketTypes',
            'event.attendees.ticketType',
            'event.vendorAssignments.serviceVendor',
        ]);

        if (!$owner->accepted_at) {
            $owner->forceFill([
                'user_id' => $owner->user_id ?: $user->id,
                'status' => 'active',
                'accepted_at' => now(),
            ])->save();
        }

        return view('event-owner.show', [
            'owner' => $owner,
            'user' => $user,
            'recommendedVendors' => $this->recommendedVendors((float) $owner->event->budget_amount),
            'budgetSlider' => EventServiceVendor::sliderBounds((float) $owner->event->budget_amount),
        ]);
    }

    public function access(string $token): View
    {
        $owner = PlannerEventOwner::with([
            'event.planner',
            'event.client',
            'event.owners',
            'event.milestones.approver',
            'event.milestones.comments.attachments',
            'event.milestones.comments.owner',
            'event.milestones.tasks.approver',
            'event.milestones.tasks.comments.attachments',
            'event.milestones.tasks.comments.owner',
            'event.packages',
            'event.ticketTypes',
            'event.attendees.ticketType',
            'event.vendorAssignments.serviceVendor',
        ])->where('access_token', $token)->firstOrFail();

        if (!$owner->accepted_at) {
            $owner->forceFill([
                'status' => 'active',
                'accepted_at' => now(),
            ])->save();
        }

        return view('event-owner.show', [
            'owner' => $owner,
            'user' => $owner->user,
            'viaInvite' => true,
            'recommendedVendors' => $this->recommendedVendors((float) $owner->event->budget_amount),
            'budgetSlider' => EventServiceVendor::sliderBounds((float) $owner->event->budget_amount),
        ]);
    }

    public function updateBudget(Request $request): RedirectResponse
    {
        $owner = $this->resolveOwner($request);

        $validated = $request->validate([
            'budget_amount' => 'required|numeric|min:100000|max:9999999999.99',
        ]);

        $owner->event->update([
            'budget_amount' => $validated['budget_amount'],
        ]);

        return back();
    }

    public function storeFeedback(Request $request): RedirectResponse
    {
        $owner = $this->resolveOwner($request);

        $validated = $request->validate([
            'commentable_type' => ['required', Rule::in(['milestone', 'task'])],
            'commentable_id' => 'required|integer',
            'body' => 'nullable|string|max:2000',
            'approval_action' => ['nullable', Rule::in(['comment', 'approved', 'changes_requested'])],
            'attachment' => 'nullable|file|max:5120',
        ]);

        $commentable = $validated['commentable_type'] === 'milestone'
            ? PlannerEventMilestone::where('planner_event_id', $owner->planner_event_id)->findOrFail($validated['commentable_id'])
            : PlannerEventTask::where('planner_event_id', $owner->planner_event_id)->findOrFail($validated['commentable_id']);

        $approvalAction = $validated['approval_action'] ?? 'comment';
        if ($approvalAction !== 'comment' && !$owner->allows('approve')) {
            abort(403);
        }
        if (($validated['body'] ?? null) && !$owner->allows('comment')) {
            abort(403);
        }
        if ($request->hasFile('attachment') && !$owner->allows('upload')) {
            abort(403);
        }

        $comment = $commentable->comments()->create([
            'planner_event_id' => $owner->planner_event_id,
            'planner_event_owner_id' => $owner->id,
            'author_type' => 'owner',
            'author_name' => $owner->name,
            'body' => $validated['body'] ?? null,
            'approval_action' => $approvalAction,
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = Helpers::upload('planner-event-comments/', $file->getClientOriginalExtension(), $file);

            $comment->attachments()->create([
                'path' => 'planner-event-comments/' . $fileName,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'size' => $file->getSize(),
            ]);
        }

        if ($approvalAction !== 'comment') {
            $commentable->forceFill([
                'approval_status' => $approvalAction,
                'approved_by_owner_id' => $owner->id,
                'approved_at' => now(),
            ])->save();
        }

        return back();
    }

    private function resolveOwner(Request $request): PlannerEventOwner
    {
        if ($request->filled('access_token')) {
            return PlannerEventOwner::where('access_token', $request->access_token)->firstOrFail();
        }

        $user = auth('customer')->user() ?? auth('web')->user();
        abort_unless($user instanceof User, 403);

        return PlannerEventOwner::where('id', $request->owner_id)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)->orWhere('email', $user->email);
            })
            ->firstOrFail();
    }

    private function recommendedVendors(float $budget): array
    {
        return EventServiceVendor::query()
            ->withinBudget($budget)
            ->orderBy('service_category')
            ->orderBy('minimum_price')
            ->get()
            ->groupBy('service_category')
            ->all();
    }
}