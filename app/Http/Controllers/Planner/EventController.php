<?php

namespace App\Http\Controllers\Planner;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\EventServiceCategory;
use App\Models\EventServiceVendor;
use App\Models\PlannerClient;
use App\Models\PlannerEvent;
use App\Models\PlannerEventAttachment;
use App\Models\PlannerEventComment;
use App\Models\PlannerEventMilestone;
use App\Models\PlannerEventOwner;
use App\Models\PlannerEventPackage;
use App\Models\PlannerEventTicketType;
use App\Models\PlannerEventTask;
use App\Models\PlannerEventAttendee;
use App\Models\PlannerEventGift;
use App\Models\PlannerEventMedia;
use App\Models\PlannerEventVendorAssignment;
use App\Models\User;
use App\Support\EventPlanningBlueprint;
use App\Services\PlannerEventInviteDeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $planner = auth('planner')->user();
        $events = PlannerEvent::with(['client', 'owners', 'milestones.tasks.category', 'tasks.category'])
            ->where('planner_id', $planner->id)
            ->latest()
            ->paginate(12);
        $clients = PlannerClient::where('planner_id', $planner->id)->orderBy('name')->get();
        $eventTypeOptions = $this->eventTypeOptions();

        $eventSummary = [
            'total' => PlannerEvent::where('planner_id', $planner->id)->count(),
            'active' => PlannerEvent::where('planner_id', $planner->id)->whereIn('status', ['published', 'active'])->count(),
            'upcoming' => PlannerEvent::where('planner_id', $planner->id)->whereDate('event_date', '>=', now()->toDateString())->count(),
            'completed' => PlannerEvent::where('planner_id', $planner->id)->where('status', 'completed')->count(),
        ];

        return view('planner-views.events.index', compact('events', 'clients', 'planner', 'eventTypeOptions', 'eventSummary'));
    }

    public function show(Request $request, PlannerEvent $event)
    {
        $event = $this->plannerEvent($event->id);
        $event->load([
            'client',
            'owners.user',
            'milestones.approver',
            'milestones.comments.attachments',
            'milestones.comments.owner',
            'milestones.tasks.category',
            'milestones.tasks.approver',
            'milestones.tasks.comments.attachments',
            'milestones.tasks.comments.owner',
            'milestones.tasks.vendorAssignment.serviceVendor.category',
            'packages.ticketTypes',
            'ticketTypes.attendees',
            'attendees.ticketType',
            'media.attendee',
            'gifts.contributions',
            'tasks.category',
            'tasks.vendorAssignment.serviceVendor.category',
            'vendorAssignments.category',
            'vendorAssignments.task',
            'vendorAssignments.serviceVendor.category',
        ]);

        $serviceCategories = $this->serviceCategories();
        $selectedTask = $event->tasks->firstWhere('id', (int) $request->query('task'));
        if (!$selectedTask) {
            $selectedTask = $event->tasks->first(fn (PlannerEventTask $task) => (bool) $task->event_service_category_id) ?: $event->tasks->first();
        }

        $vendorFilters = [
            'min_price' => $request->filled('min_price') ? (float) $request->query('min_price') : null,
            'max_price' => $request->filled('max_price') ? (float) $request->query('max_price') : (float) $event->budget_amount,
            'rating' => $request->filled('rating') ? (float) $request->query('rating') : null,
            'location' => trim((string) $request->query('location', '')),
        ];

        $matchingTaskVendors = $this->matchingTaskVendors($event, $selectedTask, $vendorFilters);
        $recommendedVendors = $this->recommendedVendors((float) $event->budget_amount);

        $this->markVendorAvailability($matchingTaskVendors, $event);
        collect($recommendedVendors)->each(fn (Collection $vendors) => $this->markVendorAvailability($vendors, $event));

        return view('planner-views.events.show', [
            'event' => $event,
            'planner' => auth('planner')->user(),
            'roleOptions' => PlannerEventOwner::roleOptions(),
            'permissionOptions' => PlannerEventOwner::permissionOptions(),
            'recommendedVendors' => $recommendedVendors,
            'budgetSlider' => EventServiceVendor::sliderBounds((float) $event->budget_amount),
            'serviceCategories' => $serviceCategories,
            'selectedTask' => $selectedTask,
            'matchingTaskVendors' => $matchingTaskVendors,
            'vendorFilters' => $vendorFilters,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'planner_client_id' => ['nullable', Rule::exists('planner_clients', 'id')->where('planner_id', auth('planner')->id())],
            'title' => 'required|string|max:255',
            'event_type' => ['required', Rule::in(array_keys($this->eventTypeOptions()))],
            'status' => 'required|in:draft,published,active,completed',
            'event_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'guest_capacity' => 'nullable|integer|min:1|max:100000',
            'budget_amount' => 'required|numeric|min:100000|max:9999999999.99',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['planner_id'] = auth('planner')->id();
        $validated['approval_status'] = ($validated['event_type'] ?? null) === 'public' ? 'pending' : 'approved';
        if (($validated['event_type'] ?? null) === 'private') {
            $validated['access_token'] = PlannerEvent::generateAccessToken();
        }
        $event = PlannerEvent::create($validated);
        $milestone = $event->milestones()->create([
            'title' => ($this->eventTypeOptions()[$event->event_type] ?? 'Event') . ' planning checklist',
            'description' => 'Auto-generated planning workflow based on the selected event type.',
            'status' => 'planned',
            'due_date' => $event->event_date,
            'sort_order' => 1,
        ]);

        $this->generateChecklistTasks($event, $milestone);

        return redirect()->route('planner.events.show', $event);
    }

    public function updateBudget(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'budget_amount' => 'required|numeric|min:100000|max:9999999999.99',
        ]);

        $event->update([
            'budget_amount' => $validated['budget_amount'],
        ]);

        $event->tasks()->whereNotNull('event_service_category_id')->get()->each(function (PlannerEventTask $task) use ($event) {
            $this->syncTaskPricing($task, (float) $event->budget_amount);
        });

        return back();
    }

    public function rotatePrivateLink(PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        abort_unless($event->event_type === 'private', 404);

        $event->rotateAccessToken();

        return back()->with('status', 'Private event link regenerated.');
    }

    public function storeOwner(Request $request, PlannerEvent $event, PlannerEventInviteDeliveryService $inviteDelivery): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('planner_event_owners', 'email')->where('planner_event_id', $event->id)],
            'phone' => 'nullable|string|max:30',
            'relationship_label' => 'required|string|max:80',
            'owner_role' => ['required', Rule::in(array_keys(PlannerEventOwner::roleOptions()))],
            'permissions' => 'nullable|array',
            'permissions.*' => ['string', Rule::in(array_keys(PlannerEventOwner::permissionOptions()))],
            'delivery_channels' => 'nullable|array',
            'delivery_channels.*' => ['string', Rule::in(['email', 'whatsapp'])],
        ]);

        $linkedUser = User::where('email', $validated['email'])->first();

        $owner = $event->owners()->create([
            'user_id' => $linkedUser?->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'relationship_label' => Str::lower($validated['relationship_label']),
            'owner_role' => $validated['owner_role'],
            'permissions' => PlannerEventOwner::normalizePermissions($validated['owner_role'], $validated['permissions'] ?? null),
            'status' => $linkedUser ? 'active' : 'pending',
            'access_token' => Str::random(40),
            'delivery_channels' => $validated['delivery_channels'] ?? ['email'],
            'invited_at' => now(),
            'accepted_at' => $linkedUser ? now() : null,
        ]);

        $inviteDelivery->send($owner->loadMissing('event.planner'), $validated['delivery_channels'] ?? ['email']);

        return back();
    }

    public function storeMilestone(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'status' => 'required|in:planned,in-progress,completed',
            'due_date' => 'nullable|date',
        ]);

        $validated['sort_order'] = (int) $event->milestones()->max('sort_order') + 1;
        $event->milestones()->create($validated);

        return back();
    }

    public function storePackage(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'capacity' => 'nullable|integer|min:1',
            'status' => 'required|in:draft,active,archived',
        ]);

        $event->packages()->create($validated);

        return back();
    }

    public function storeTicketType(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'planner_event_package_id' => ['nullable', Rule::exists('planner_event_packages', 'id')->where('planner_event_id', $event->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'sale_start' => 'nullable|date',
            'sale_end' => 'nullable|date|after_or_equal:sale_start',
            'status' => 'required|in:draft,live,sold_out',
        ]);

        $validated['sold'] = 0;

        $event->ticketTypes()->create($validated);

        return back();
    }

    public function storeAttendee(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'planner_event_ticket_type_id' => ['nullable', Rule::exists('event_tickets', 'id')->where('event_id', $event->id)],
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'status' => 'required|in:invited,registered,checked_in,cancelled',
        ]);

        $validated['profile_completed'] = true;
        $validated['registration_completed_at'] = now();
        $validated['registered_by_user_id'] = auth('planner')->user()?->user_id;

        $event->attendees()->create($validated);

        return back();
    }

    public function updateExperienceSettings(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'shared_gallery_enabled' => 'nullable|boolean',
            'allow_attendee_gallery_uploads' => 'nullable|boolean',
            'gift_registry_enabled' => 'nullable|boolean',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $event->update([
            'shared_gallery_enabled' => (bool) $request->boolean('shared_gallery_enabled'),
            'allow_attendee_gallery_uploads' => (bool) $request->boolean('allow_attendee_gallery_uploads'),
            'gift_registry_enabled' => (bool) $request->boolean('gift_registry_enabled'),
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
        ]);

        return back();
    }

    public function storeMedia(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'asset' => 'required|file|max:20480|mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/quicktime,video/webm',
            'caption' => 'nullable|string|max:255',
        ]);

        $file = $request->file('asset');
        $fileName = Helpers::upload('planner-event-gallery/', $file->getClientOriginalExtension(), $file);
        $mediaType = str_starts_with((string) $file->getMimeType(), 'video/') ? 'video' : 'image';
        $planner = auth('planner')->user();

        $event->media()->create([
            'uploaded_by_type' => 'planner',
            'uploaded_by_name' => trim(($planner->f_name ?? '') . ' ' . ($planner->l_name ?? '')),
            'uploaded_by_email' => $planner->email,
            'file_name' => $fileName,
            'media_type' => $mediaType,
            'mime_type' => $file->getMimeType(),
            'caption' => $validated['caption'] ?? null,
            'is_approved' => true,
        ]);

        return back();
    }

    public function storeGift(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'target_amount' => 'required|numeric|min:0',
            'contribution_mode' => 'required|in:full,partial,both',
            'image' => 'nullable|file|max:5120|mimetypes:image/jpeg,image/png,image/webp',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = Helpers::upload('planner-event-gifts/', $request->file('image')->getClientOriginalExtension(), $request->file('image'));
        }

        $event->gifts()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'target_amount' => $validated['target_amount'],
            'contribution_mode' => $validated['contribution_mode'],
            'status' => 'active',
            'image' => $imageName,
        ]);

        return back();
    }

    public function storeVendorAssignment(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'planner_event_task_id' => ['nullable', Rule::exists('planner_event_tasks', 'id')->where('planner_event_id', $event->id)],
            'event_service_category_id' => ['nullable', Rule::exists('event_service_categories', 'id')],
            'service_category' => 'required|string|max:255',
            'vendor_name' => 'required|string|max:255',
            'vendor_email' => 'nullable|email|max:255',
            'vendor_phone' => 'nullable|string|max:30',
            'status' => 'required|in:prospect,shortlisted,booked,completed',
            'notes' => 'nullable|string|max:2000',
        ]);

        $task = $request->filled('planner_event_task_id') ? $event->tasks()->findOrFail($request->integer('planner_event_task_id')) : null;
        $category = $task?->category;
        if (!$category && $request->filled('event_service_category_id')) {
            $category = EventServiceCategory::find($request->integer('event_service_category_id'));
        }

        $catalogVendor = $this->resolveCatalogVendor($category?->id, $validated);

        if ($catalogVendor && in_array($validated['status'], ['booked', 'completed'], true) && ! $catalogVendor->isAvailableForDate($event->event_date)) {
            return back()->withErrors([
                'service_vendor' => 'This catalog vendor is already booked for the selected event date.',
            ]);
        }

        $assignment = $event->vendorAssignments()->create([
            'planner_event_task_id' => $task?->id,
            'event_service_vendor_id' => $catalogVendor?->id,
            'event_service_category_id' => $category?->id,
            'service_category' => $category?->name ?: $validated['service_category'],
            'vendor_name' => $validated['vendor_name'],
            'vendor_id' => $catalogVendor?->vendor_id,
            'vendor_email' => $validated['vendor_email'] ?? null,
            'vendor_phone' => $validated['vendor_phone'] ?? null,
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? ($catalogVendor ? 'Matched from catalog vendor.' : null),
        ]);

        if ($task) {
            $this->syncTaskWithAssignment($task, $assignment);
        }

        return back();
    }

    public function storeSuggestedVendor(Request $request, PlannerEvent $event, EventServiceVendor $serviceVendor): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'planner_event_task_id' => ['nullable', Rule::exists('planner_event_tasks', 'id')->where('planner_event_id', $event->id)],
            'status' => 'nullable|in:prospect,shortlisted,booked,completed',
        ]);

        $task = $request->filled('planner_event_task_id') ? $event->tasks()->findOrFail($request->integer('planner_event_task_id')) : null;

        if (($validated['status'] ?? 'shortlisted') === 'booked' && ! $serviceVendor->isAvailableForDate($event->event_date)) {
            return back()->withErrors([
                'service_vendor' => 'This vendor is already booked for the selected event date.',
            ]);
        }

        $assignment = $event->vendorAssignments()->create([
            'planner_event_task_id' => $task?->id,
            'event_service_vendor_id' => $serviceVendor->id,
            'event_service_category_id' => $serviceVendor->event_service_category_id,
            'service_category' => $serviceVendor->service_category,
            'vendor_name' => $serviceVendor->vendor_name,
            'vendor_id' => $serviceVendor->vendor_id,
            'vendor_email' => $serviceVendor->contact_email,
            'vendor_phone' => $serviceVendor->contact_phone,
            'status' => $validated['status'] ?? 'shortlisted',
            'notes' => trim(($serviceVendor->short_description ? $serviceVendor->short_description . ' ' : '') . 'Budget range: ' . $serviceVendor->price_range_label),
        ]);

        if ($task) {
            $this->syncTaskWithAssignment($task, $assignment);
        }

        return back();
    }

    public function storeTask(Request $request, PlannerEvent $event, PlannerEventMilestone $milestone): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);
        abort_unless($milestone->planner_event_id === $event->id, 404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'event_service_category_id' => ['nullable', Rule::exists('event_service_categories', 'id')],
            'description' => 'nullable|string|max:2000',
            'status' => 'required|in:pending,in-progress,completed',
            'completion_percentage' => 'required|integer|min:0|max:100',
            'due_date' => 'nullable|date',
        ]);

        $normalized = $this->normalizeTaskPayload($validated);
        $task = $event->tasks()->create($normalized + [
            'task_name' => $validated['title'],
            'planner_event_milestone_id' => $milestone->id,
        ]);

        $this->syncTaskPricing($task, (float) $event->budget_amount);

        return back();
    }

    public function updateTask(Request $request, PlannerEvent $event, PlannerEventTask $task): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);
        abort_unless($task->planner_event_id === $event->id, 404);

        $validated = $request->validate([
            'event_service_category_id' => ['nullable', Rule::exists('event_service_categories', 'id')],
            'status' => 'required|in:pending,in-progress,completed',
            'completion_percentage' => 'required|integer|min:0|max:100',
        ]);

        $task->update($this->normalizeTaskPayload($validated));
        if ($request->filled('event_service_category_id')) {
            $task->update([
                'event_service_category_id' => $request->integer('event_service_category_id'),
            ]);
        }

        $this->syncTaskPricing($task->fresh(), (float) $event->budget_amount);

        return back();
    }

    public function storePlannerComment(Request $request, PlannerEvent $event): RedirectResponse
    {
        $event = $this->plannerEvent($event->id);

        $validated = $request->validate([
            'commentable_type' => ['required', Rule::in(['milestone', 'task'])],
            'commentable_id' => 'required|integer',
            'body' => 'nullable|string|max:2000',
            'attachment' => 'nullable|file|max:5120',
        ]);

        $commentable = $validated['commentable_type'] === 'milestone'
            ? $event->milestones()->findOrFail($validated['commentable_id'])
            : $event->tasks()->findOrFail($validated['commentable_id']);

        $planner = auth('planner')->user();

        $comment = $commentable->comments()->create([
            'planner_event_id' => $event->id,
            'author_type' => 'planner',
            'author_name' => trim($planner->f_name . ' ' . $planner->l_name),
            'body' => $validated['body'] ?? null,
            'approval_action' => 'comment',
        ]);

        $this->storeAttachmentIfPresent($comment, $request);

        return back();
    }

    private function plannerEvent(int $eventId): PlannerEvent
    {
        return PlannerEvent::query()
            ->where('planner_id', auth('planner')->id())
            ->findOrFail($eventId);
    }

    private function normalizeTaskPayload(array $validated): array
    {
        if ((int) $validated['completion_percentage'] >= 100) {
            $validated['completion_percentage'] = 100;
            $validated['status'] = 'completed';
        } elseif ((int) $validated['completion_percentage'] > 0 && $validated['status'] === 'pending') {
            $validated['status'] = 'in-progress';
        } elseif ((int) $validated['completion_percentage'] === 0 && $validated['status'] === 'completed') {
            $validated['status'] = 'pending';
        }

        $validated['is_completed'] = $validated['status'] === 'completed' || (int) $validated['completion_percentage'] >= 100;

        return $validated;
    }

    private function storeAttachmentIfPresent(PlannerEventComment $comment, Request $request): void
    {
        if (!$request->hasFile('attachment')) {
            return;
        }

        $file = $request->file('attachment');
        $fileName = Helpers::upload('planner-event-comments/', $file->getClientOriginalExtension(), $file);

        $comment->attachments()->create([
            'path' => 'planner-event-comments/' . $fileName,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }

    private function recommendedVendors(float $budget): array
    {
        return EventServiceVendor::query()
            ->with('category')
            ->withinBudget($budget)
            ->orderBy('service_category')
            ->orderByDesc('rating')
            ->orderBy('minimum_price')
            ->get()
            ->groupBy(fn (EventServiceVendor $vendor) => $vendor->service_category_label)
            ->all();
    }

    private function serviceCategories(): Collection
    {
        return EventServiceCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    private function eventTypeOptions(): array
    {
        return EventPlanningBlueprint::eventTypeOptions();
    }

    private function eventTaskTemplates(): array
    {
        return EventPlanningBlueprint::taskTemplates();
    }

    private function generateChecklistTasks(PlannerEvent $event, PlannerEventMilestone $milestone): void
    {
        $categoryMap = $this->serviceCategories()->keyBy('name');
        $tasks = $this->eventTaskTemplates()[$event->event_type] ?? $this->eventTaskTemplates()['private'];

        foreach ($tasks as $taskDefinition) {
            $dueDate = null;
            if ($event->event_date) {
                $dueDate = Carbon::parse($event->event_date)->subDays((int) $taskDefinition['days_before']);
            }

            $task = $event->tasks()->create([
                'planner_event_milestone_id' => $milestone->id,
                'task_name' => $taskDefinition['name'],
                'title' => $taskDefinition['name'],
                'event_service_category_id' => $categoryMap[$taskDefinition['category']]->id ?? null,
                'description' => $taskDefinition['description'],
                'status' => 'pending',
                'completion_percentage' => 0,
                'due_date' => $dueDate,
                'is_completed' => false,
            ]);

            $this->syncTaskPricing($task, (float) $event->budget_amount);
        }
    }

    private function syncTaskPricing(PlannerEventTask $task, float $budget): void
    {
        if (!$task->event_service_category_id) {
            $task->update([
                'min_price' => null,
                'max_price' => null,
            ]);

            return;
        }

        $query = EventServiceVendor::query()
            ->where('is_active', true)
            ->where('event_service_category_id', $task->event_service_category_id);

        $budgetAware = (clone $query)->withinBudget($budget)->get(['minimum_price', 'maximum_price']);
        $vendorRange = $budgetAware->isNotEmpty() ? $budgetAware : $query->get(['minimum_price', 'maximum_price']);

        $task->update([
            'min_price' => $vendorRange->min('minimum_price'),
            'max_price' => $vendorRange->max('maximum_price'),
        ]);
    }

    private function matchingTaskVendors(PlannerEvent $event, ?PlannerEventTask $task, array $filters): Collection
    {
        if (!$task || !$task->event_service_category_id) {
            return collect();
        }

        return EventServiceVendor::query()
            ->with(['category', 'vendor.store'])
            ->where('is_active', true)
            ->where('event_service_category_id', $task->event_service_category_id)
            ->where('minimum_price', '<=', (float) $event->budget_amount)
            ->when($filters['min_price'] !== null, function ($query) use ($filters) {
                $query->where('maximum_price', '>=', (float) $filters['min_price']);
            })
            ->when($filters['max_price'] !== null, function ($query) use ($filters) {
                $query->where('minimum_price', '<=', (float) $filters['max_price']);
            })
            ->when($filters['rating'] !== null, function ($query) use ($filters) {
                $query->where('rating', '>=', (float) $filters['rating']);
            })
            ->when($filters['location'] !== '', function ($query) use ($filters) {
                $query->where('service_location', 'like', '%' . $filters['location'] . '%');
            })
            ->orderByDesc('is_featured')
            ->orderByDesc('rating')
            ->orderBy('minimum_price')
            ->get();
    }

    private function markVendorAvailability(Collection $vendors, PlannerEvent $event): void
    {
        $vendors->each(function (EventServiceVendor $vendor) use ($event) {
            $isAvailable = $vendor->isAvailableForDate($event->event_date);

            $vendor->setAttribute('is_available_for_event_date', $isAvailable);
            $vendor->setAttribute(
                'availability_message',
                $isAvailable
                    ? 'Available for this event date.'
                    : 'Already booked for ' . Carbon::parse($event->event_date)->format('d M Y')
            );
        });
    }

    private function resolveCatalogVendor(?int $categoryId, array $validated): ?EventServiceVendor
    {
        if (!$categoryId) {
            return null;
        }

        return EventServiceVendor::query()
            ->where('event_service_category_id', $categoryId)
            ->where('vendor_name', $validated['vendor_name'])
            ->when(!empty($validated['vendor_email']), function ($query) use ($validated) {
                $query->where('contact_email', $validated['vendor_email']);
            })
            ->when(!empty($validated['vendor_phone']), function ($query) use ($validated) {
                $query->where('contact_phone', $validated['vendor_phone']);
            })
            ->first();
    }

    private function syncTaskWithAssignment(PlannerEventTask $task, PlannerEventVendorAssignment $assignment): void
    {
        $task->update([
            'planner_event_vendor_assignment_id' => $assignment->id,
            'event_service_category_id' => $assignment->event_service_category_id ?: $task->event_service_category_id,
            'min_price' => $assignment->serviceVendor?->minimum_price ?? $task->min_price,
            'max_price' => $assignment->serviceVendor?->maximum_price ?? $task->max_price,
            'status' => $assignment->status === 'completed' ? 'completed' : 'in-progress',
            'completion_percentage' => $assignment->status === 'completed'
                ? 100
                : max((int) $task->completion_percentage, $assignment->status === 'booked' ? 75 : 25),
            'is_completed' => $assignment->status === 'completed',
        ]);
    }
}