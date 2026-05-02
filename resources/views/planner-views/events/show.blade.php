@extends('layouts.planner.app')

@section('title', $event->title)

@push('css_or_js')
    <style>
        .planner-event-hero { border-radius: 28px; padding: 28px; background: linear-gradient(135deg, rgba(16, 58, 82, 0.96), rgba(43, 107, 132, 0.88)); color: #fff; box-shadow: 0 24px 40px rgba(16, 58, 82, 0.18); }
        .planner-event-hero__eyebrow { letter-spacing: 0.18em; text-transform: uppercase; font-size: 11px; color: rgba(255,255,255,0.72); margin-bottom: 10px; }
        .planner-event-hero__chips { display: flex; flex-wrap: wrap; gap: 10px; }
        .planner-event-hero__chip { display: inline-flex; align-items: center; padding: 8px 12px; border-radius: 999px; background: rgba(255,255,255,0.12); color: #fff; font-size: 12px; }
        .planner-metrics-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; margin: 22px 0 28px; }
        .planner-metric-card { border-radius: 20px; padding: 18px; background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(243,247,250,0.98)); box-shadow: 0 14px 32px rgba(16, 58, 82, 0.08); }
        .planner-metric-card__label { font-size: 12px; text-transform: uppercase; letter-spacing: 0.08em; color: #5e7280; margin-bottom: 10px; }
        .planner-metric-card__value { font-size: 28px; font-weight: 700; color: #103a52; }
        .budget-slider-card { background: linear-gradient(135deg, rgba(16, 58, 82, 0.08), rgba(119, 227, 200, 0.15)); border-radius: 20px; padding: 20px; }
        .budget-amount { font-size: 28px; font-weight: 700; color: #103a52; }
        .vendor-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .vendor-card { border: 1px solid rgba(16, 58, 82, 0.08); border-radius: 16px; padding: 16px; background: #fff; }
        .vendor-card--unavailable { opacity: 0.55; background: #f4f7f9; }
        .vendor-card__price { font-weight: 600; color: #0f2330; }
        .task-engine-table th, .task-engine-table td { vertical-align: middle; }
        .task-engine-row--active { background: rgba(16, 58, 82, 0.06); }
        .task-check { width: 18px; height: 18px; }
        .milestone-board { border: 1px solid rgba(16, 58, 82, 0.08); border-radius: 24px; padding: 20px; background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(246,249,251,0.98)); box-shadow: 0 14px 32px rgba(16, 58, 82, 0.06); }
        .milestone-board__header { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 16px; }
        .milestone-board__meta { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px; }
        .planner-pill { display: inline-flex; align-items: center; padding: 6px 10px; border-radius: 999px; background: rgba(16, 58, 82, 0.08); color: #103a52; font-size: 12px; }
        .milestone-task-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; }
        .milestone-task-card { border-radius: 18px; padding: 16px; background: #fff; border: 1px solid rgba(16, 58, 82, 0.08); box-shadow: 0 10px 24px rgba(16, 58, 82, 0.05); }
        .milestone-task-card--active { border-color: rgba(32, 201, 151, 0.55); box-shadow: 0 16px 28px rgba(32, 201, 151, 0.14); }
        .milestone-task-card__top { display: flex; justify-content: space-between; gap: 12px; align-items: flex-start; }
        .milestone-task-card__meta { display: flex; flex-wrap: wrap; gap: 8px; margin: 12px 0; }
        .milestone-task-card__footer { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 12px; }
        .planner-note-card { border-radius: 18px; border: 1px solid rgba(16, 58, 82, 0.08); background: #fff; }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('[data-budget-slider]').forEach(function (slider) {
                var target = document.querySelector(slider.dataset.target);
                if (!target) {
                    return;
                }

                var update = function () {
                    var value = Number(slider.value || 0);
                    target.textContent = 'N' + value.toLocaleString();
                };

                slider.addEventListener('input', update);
                update();
            });

            document.querySelectorAll('[data-task-toggle-form]').forEach(function (form) {
                var checkbox = form.querySelector('[data-task-checkbox]');
                var statusInput = form.querySelector('[data-task-status]');
                var progressInput = form.querySelector('[data-task-progress]');
                if (!checkbox || !statusInput || !progressInput) {
                    return;
                }

                checkbox.addEventListener('change', function () {
                    if (checkbox.checked) {
                        statusInput.value = 'completed';
                        progressInput.value = '100';
                    } else {
                        statusInput.value = 'pending';
                        progressInput.value = '0';
                    }

                    form.submit();
                });
            });
        });
    </script>
@endpush

@section('content')
    @php
        $completedTasks = $event->tasks->where('is_completed', true)->count();
        $openTasks = $event->tasks->where('is_completed', false)->count();
        $bookedVendors = $event->vendorAssignments->whereIn('status', ['booked', 'completed'])->count();
        $ticketsSold = $event->ticketTypes->sum('sold');
        $sharedUploads = $event->approvedMedia->count();
        $pendingAttendeeProfiles = $event->attendees->where('profile_completed', false)->count();
        $budgetSpent = $event->vendorAssignments->sum(function ($assignment) {
            return optional($assignment->serviceVendor)->starting_price ?? 0;
        });
        $budgetRemaining = max((float) $event->budget_amount - (float) $budgetSpent, 0);
    @endphp

    <div class="planner-event-hero mb-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-4">
            <div>
                <a href="{{ route('planner.events.index') }}" class="small d-inline-block mb-3 text-white-50">&larr; Back to events</a>
                <div class="planner-event-hero__eyebrow">Planner board</div>
                <h1 class="h2 mb-2 text-white">{{ $event->title }}</h1>
                <p class="mb-3 text-white-50">Run the event like an ops board: track deadlines, move through milestone tasks, assign vendors, and keep the budget signal in view.</p>
                <div class="planner-event-hero__chips">
                    <span class="planner-event-hero__chip">{{ ucfirst(str_replace('-', ' ', $event->event_type)) }}</span>
                    <span class="planner-event-hero__chip">{{ $event->event_date ? $event->event_date->format('d M Y') : 'Date pending' }}</span>
                    <span class="planner-event-hero__chip">{{ $event->location ?: 'Location pending' }}</span>
                    <span class="planner-event-hero__chip">{{ $event->owners->count() }} owners</span>
                </div>
            </div>
            <div class="text-right">
                <div class="badge badge-light text-capitalize mb-2 px-3 py-2">{{ $event->status }}</div>
                <div class="small text-white-50">Overall progress {{ $event->progress_percentage }}%</div>
                <div class="progress mt-2" style="width: 240px; height: 8px; border-radius: 999px; background: rgba(255,255,255,0.16);">
                    <div class="progress-bar bg-info" style="width: {{ $event->progress_percentage }}%"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="planner-metrics-grid">
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Open Tasks</div>
            <div class="planner-metric-card__value">{{ $openTasks }}</div>
            <div class="small text-muted mt-2">{{ $completedTasks }} already completed</div>
        </div>
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Milestones</div>
            <div class="planner-metric-card__value">{{ $event->milestones->count() }}</div>
            <div class="small text-muted mt-2">{{ $event->tasks->count() }} tasks on board</div>
        </div>
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Booked Vendors</div>
            <div class="planner-metric-card__value">{{ $bookedVendors }}</div>
            <div class="small text-muted mt-2">{{ $event->vendorAssignments->count() }} total assignments</div>
        </div>
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Budget Remaining</div>
            <div class="planner-metric-card__value">N{{ number_format($budgetRemaining, 0) }}</div>
            <div class="small text-muted mt-2">Budget set at N{{ number_format((float) $event->budget_amount, 0) }}</div>
        </div>
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Tickets Sold</div>
            <div class="planner-metric-card__value">{{ $ticketsSold }}</div>
            <div class="small text-muted mt-2">{{ $pendingAttendeeProfiles }} attendee profiles pending</div>
        </div>
        <div class="planner-metric-card">
            <div class="planner-metric-card__label">Shared Uploads</div>
            <div class="planner-metric-card__value">{{ $sharedUploads }}</div>
            <div class="small text-muted mt-2">{{ $event->gifts->count() }} gift registry items</div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="card planner-card h-100">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Event summary</h3>
                    <div class="mb-2"><strong>Client:</strong> {{ $event->client?->name ?: 'Independent event' }}</div>
                    <div class="mb-2"><strong>Date:</strong> {{ $event->event_date ? $event->event_date->format('d M Y') : 'Pending' }}</div>
                    <div class="mb-2"><strong>Location:</strong> {{ $event->location ?: 'Pending' }}</div>
                    <div class="mb-2"><strong>Guest capacity:</strong> {{ $event->guest_capacity ?: 'TBD' }}</div>
                    <div class="mb-2"><strong>Event type:</strong> {{ ucfirst(str_replace('-', ' ', $event->event_type)) }}</div>
                    @if($event->event_type === 'private' && $event->access_token)
                        <div class="mb-2"><strong>Private access:</strong> <a href="{{ route('events.private.show', $event->access_token) }}" target="_blank">Open secure link</a></div>
                        <form method="post" action="{{ route('planner.events.private-link.rotate', $event) }}" class="mb-2">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary">Regenerate private link</button>
                        </form>
                    @elseif($event->event_type !== 'private' && in_array($event->status, ['published', 'active'], true))
                        <div class="mb-2"><strong>Public page:</strong> <a href="{{ route('events.public.show', ['slug' => $event->slug]) }}" target="_blank">Open public event page</a></div>
                    @endif
                    <div class="mb-2"><strong>Budget:</strong> N{{ number_format((float) $event->budget_amount, 0) }}</div>
                    <div class="mb-2"><strong>Owners invited:</strong> {{ $event->owners->count() }}</div>
                    <div class="mb-0"><strong>Last update:</strong> {{ $event->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card planner-card h-100">
                <div class="card-body p-4">
                    <div class="budget-slider-card mb-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div>
                                <h3 class="h5 mb-2">Budget and vendor filter</h3>
                                <div class="text-muted mb-2">Budget is required for each event and drives which vendors appear per task. Increase the budget to widen the task-specific vendor pool.</div>
                                <div class="budget-amount" id="planner-budget-display">N{{ number_format((float) $event->budget_amount, 0) }}</div>
                            </div>
                            <div class="small text-muted text-right">Vendors shown: {{ collect($recommendedVendors)->flatten(1)->count() }}</div>
                        </div>
                        <form method="post" action="{{ route('planner.events.budget.update', $event) }}" class="mt-3">
                            @csrf
                            <input type="range" name="budget_amount" class="custom-range" min="{{ $budgetSlider['min'] }}" max="{{ $budgetSlider['max'] }}" step="{{ $budgetSlider['step'] }}" value="{{ (int) $event->budget_amount }}" data-budget-slider data-target="#planner-budget-display">
                            <div class="d-flex justify-content-between small text-muted"><span>N{{ number_format($budgetSlider['min'], 0) }}</span><span>N{{ number_format($budgetSlider['max'], 0) }}</span></div>
                            <button type="submit" class="btn btn-sm btn-outline-primary mt-3">Update budget and refresh matches</button>
                        </form>
                    </div>

                    <h3 class="h5 mb-3">Invite event owners</h3>
                    <form method="post" action="{{ route('planner.events.owners.store', $event) }}" class="row g-3">
                        @csrf
                        <div class="col-md-6"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="col-md-6"><label>Email</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-4"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="col-md-4"><label>Relationship</label><input type="text" name="relationship_label" class="form-control" value="event owner" required></div>
                        <div class="col-md-4"><label>Stakeholder role</label><select name="owner_role" class="form-control">@foreach($roleOptions as $roleValue => $roleLabel)<option value="{{ $roleValue }}">{{ $roleLabel }}</option>@endforeach</select></div>
                        <div class="col-md-6"><label>Delivery</label><div class="d-flex gap-3 flex-wrap pt-2"><label class="mb-0 mr-3"><input type="checkbox" name="delivery_channels[]" value="email" checked> Email</label><label class="mb-0"><input type="checkbox" name="delivery_channels[]" value="whatsapp"> WhatsApp</label></div></div>
                        <div class="col-md-6"><label>Permissions</label><div class="d-flex gap-3 flex-wrap pt-2">@foreach($permissionOptions as $permissionValue => $permissionLabel)<label class="mb-0 mr-3"><input type="checkbox" name="permissions[]" value="{{ $permissionValue }}" {{ in_array($permissionValue, ['view_progress','comment','approve','upload'], true) ? 'checked' : '' }}> {{ $permissionLabel }}</label>@endforeach</div></div>
                        <div class="col-12"><button type="submit" class="btn btn--primary">Invite owner and send access</button></div>
                    </form>

                    <div class="mt-4">
                        @forelse($event->owners as $owner)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between flex-wrap gap-3">
                                    <div>
                                        <div class="font-weight-semibold">{{ $owner->name }}</div>
                                        <div class="small text-muted">{{ $owner->email }}{{ $owner->phone ? ' • ' . $owner->phone : '' }}</div>
                                        <div class="small text-muted">{{ ucfirst($owner->relationship_label) }} • {{ $roleOptions[$owner->owner_role] ?? ucfirst($owner->owner_role) }} • {{ ucfirst($owner->status) }}</div>
                                        <div class="small text-muted">Permissions: {{ collect($owner->granted_permissions)->map(fn ($permission) => $permissionOptions[$permission] ?? $permission)->join(', ') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="small text-muted">Invite link</div>
                                        <a class="small" href="{{ route('event-owner.access', $owner->access_token) }}" target="_blank">Open owner portal</a>
                                        <div class="small text-muted mt-1">{{ $owner->accepted_at ? 'Accepted ' . $owner->accepted_at->diffForHumans() : 'Awaiting first access' }}</div>
                                        <div class="small text-muted">Email {{ $owner->email_sent_at ? 'sent ' . $owner->email_sent_at->diffForHumans() : 'not sent' }}{{ $owner->phone ? ' • WhatsApp ' . ($owner->whatsapp_sent_at ? 'sent ' . $owner->whatsapp_sent_at->diffForHumans() : 'not sent') : '' }}</div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-muted">No event owners invited yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Create milestone</h3>
                    <form method="post" action="{{ route('planner.events.milestones.store', $event) }}">
                        @csrf
                        <div class="form-group"><label>Title</label><input type="text" name="title" class="form-control" required></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="planned">Planned</option><option value="in-progress">In progress</option><option value="completed">Completed</option></select></div>
                        <div class="form-group"><label>Due date</label><input type="date" name="due_date" class="form-control"></div>
                        <div class="form-group"><label>Description</label><textarea name="description" rows="4" class="form-control"></textarea></div>
                        <button type="submit" class="btn btn--primary">Save milestone</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                        <div>
                            <h3 class="h5 mb-1">Task engine</h3>
                            <div class="text-muted">Tasks are generated from the selected event type and priced from the mapped vendor category.</div>
                        </div>
                        @if($selectedTask)
                            <div class="small text-muted">Active task: <strong>{{ $selectedTask->task_name }}</strong></div>
                        @endif
                    </div>
                    @forelse($event->milestones as $milestone)
                        <div class="milestone-board mb-4">
                            <div class="milestone-board__header">
                                <div>
                                    <div class="font-weight-semibold">{{ $milestone->title }}</div>
                                    <div class="small text-muted">{{ $milestone->description ?: 'Planner milestone update.' }}</div>
                                    <div class="milestone-board__meta">
                                        <span class="planner-pill">Due {{ $milestone->due_date ? $milestone->due_date->format('d M Y') : 'TBD' }}</span>
                                        <span class="planner-pill">{{ $milestone->tasks->count() }} tasks</span>
                                        <span class="planner-pill">Updated {{ $milestone->updated_at->diffForHumans() }}</span>
                                        <span class="planner-pill">Owner approval: {{ str_replace('_', ' ', $milestone->approval_status) }}{{ $milestone->approver ? ' by ' . $milestone->approver->name : '' }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="badge badge-soft-secondary text-capitalize mb-2">{{ $milestone->status }}</div>
                                    <div class="small text-muted">{{ $milestone->progress_percentage }}%</div>
                                </div>
                            </div>
                            <div class="progress mb-3" style="height: 8px; border-radius: 999px;">
                                <div class="progress-bar bg-success" style="width: {{ $milestone->progress_percentage }}%"></div>
                            </div>

                            <form method="post" action="{{ route('planner.events.tasks.store', [$event, $milestone]) }}" class="row g-3 mb-3 p-3 bg-light rounded">
                                @csrf
                                <div class="col-md-6"><label>Task title</label><input type="text" name="title" class="form-control" required></div>
                                <div class="col-md-3"><label>Vendor category</label><select name="event_service_category_id" class="form-control"><option value="">No vendor needed</option>@foreach($serviceCategories as $serviceCategory)<option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option>@endforeach</select></div>
                                <div class="col-md-3"><label>Status</label><select name="status" class="form-control"><option value="pending">Pending</option><option value="in-progress">In progress</option><option value="completed">Completed</option></select></div>
                                <div class="col-md-3"><label>% complete</label><input type="number" min="0" max="100" name="completion_percentage" class="form-control" value="0" required></div>
                                <div class="col-md-3"><label>Due date</label><input type="date" name="due_date" class="form-control"></div>
                                <div class="col-12"><label>Description</label><input type="text" name="description" class="form-control"></div>
                                <div class="col-12"><button type="submit" class="btn btn-sm btn--primary">Add task</button></div>
                            </form>

                            @if($milestone->tasks->isNotEmpty())
                                <div class="milestone-task-grid">
                                    @foreach($milestone->tasks as $task)
                                        <div class="milestone-task-card {{ $selectedTask && $selectedTask->id === $task->id ? 'milestone-task-card--active' : '' }}">
                                            <div class="milestone-task-card__top">
                                                <div>
                                                    <div class="font-weight-semibold">{{ $task->task_name }}</div>
                                                    <div class="small text-muted">{{ $task->description ?: 'Task managed by planner.' }}</div>
                                                </div>
                                                <form method="post" action="{{ route('planner.events.tasks.update', [$event, $task]) }}" data-task-toggle-form>
                                                    @csrf
                                                    <input type="hidden" name="status" value="{{ $task->is_completed ? 'completed' : 'pending' }}" data-task-status>
                                                    <input type="hidden" name="completion_percentage" value="{{ $task->is_completed ? 100 : 0 }}" data-task-progress>
                                                    <input type="checkbox" class="task-check" data-task-checkbox {{ $task->is_completed ? 'checked' : '' }}>
                                                </form>
                                            </div>

                                            <div class="milestone-task-card__meta">
                                                <span class="planner-pill">{{ $task->service_category_label ?: 'No vendor category' }}</span>
                                                <span class="planner-pill">{{ $task->price_range_label ?: 'Quote TBD' }}</span>
                                                <span class="planner-pill">{{ $task->due_date ? $task->due_date->format('d M Y') : 'No due date' }}</span>
                                            </div>

                                            <div class="small text-muted">Vendor: {{ $task->vendorAssignment?->vendor_name ?: 'No vendor assigned' }}</div>
                                            <div class="small text-muted">Owner approval: {{ str_replace('_', ' ', $task->approval_status) }}{{ $task->approver ? ' by ' . $task->approver->name : '' }}</div>

                                            <div class="progress mt-3" style="height: 8px; border-radius: 999px;">
                                                <div class="progress-bar bg-info" style="width: {{ $task->completion_percentage }}%"></div>
                                            </div>

                                            <div class="milestone-task-card__footer">
                                                <div>
                                                    <span class="badge badge-soft-info text-capitalize">{{ $task->status }}</span>
                                                    <div class="small text-muted mt-1">{{ $task->completion_percentage }}% complete</div>
                                                </div>
                                                <a href="{{ route('planner.events.show', ['event' => $event->id, 'task' => $task->id]) }}" class="btn btn-sm btn-outline-primary">Find vendors</a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="small text-muted">No tasks added yet.</div>
                            @endif

                            <div class="mt-3 p-3 bg-light rounded planner-note-card">
                                <div class="font-weight-semibold mb-2">Milestone discussion</div>
                                @forelse($milestone->comments as $comment)
                                    <div class="border rounded p-2 mb-2 bg-white">
                                        <div class="small font-weight-semibold">{{ $comment->author_name }} <span class="text-muted text-capitalize">• {{ $comment->author_type }}</span></div>
                                        <div class="small text-muted">{{ $comment->body ?: 'Attachment or approval only.' }}</div>
                                        @if($comment->approval_action !== 'comment')<div class="small text-info text-capitalize">{{ str_replace('_', ' ', $comment->approval_action) }}</div>@endif
                                        @foreach($comment->attachments as $attachment)
                                            <div class="small"><a href="{{ $attachment->url }}" target="_blank">{{ $attachment->original_name }}</a></div>
                                        @endforeach
                                    </div>
                                @empty
                                    <div class="small text-muted mb-2">No comments yet.</div>
                                @endforelse
                                <form method="post" action="{{ route('planner.events.comments.store', $event) }}" enctype="multipart/form-data" class="row g-2">
                                    @csrf
                                    <input type="hidden" name="commentable_type" value="milestone">
                                    <input type="hidden" name="commentable_id" value="{{ $milestone->id }}">
                                    <div class="col-md-8"><input type="text" name="body" class="form-control" placeholder="Add a planner note for owners"></div>
                                    <div class="col-md-2"><input type="file" name="attachment" class="form-control"></div>
                                    <div class="col-md-2"><button type="submit" class="btn btn-sm btn-outline-secondary w-100">Post</button></div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted">No milestones created yet.</div>
                    @endforelse

                    @if($selectedTask)
                        <div class="border rounded p-3 mt-4 bg-light">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                                <div>
                                    <div class="font-weight-semibold">Vendor matching for {{ $selectedTask->task_name }}</div>
                                    <div class="small text-muted">{{ $selectedTask->service_category_label ?: 'Map this task to a vendor category first.' }}{{ $selectedTask->price_range_label ? ' • Quote range ' . $selectedTask->price_range_label : '' }}</div>
                                </div>
                                <div class="small text-muted">{{ $matchingTaskVendors->count() }} vendors match current filters</div>
                            </div>

                            <form method="post" action="{{ route('planner.events.tasks.update', [$event, $selectedTask]) }}" class="row g-3 mb-4">
                                @csrf
                                <div class="col-md-4"><label>Vendor category</label><select name="event_service_category_id" class="form-control"><option value="">No vendor needed</option>@foreach($serviceCategories as $serviceCategory)<option value="{{ $serviceCategory->id }}" {{ $selectedTask->event_service_category_id === $serviceCategory->id ? 'selected' : '' }}>{{ $serviceCategory->name }}</option>@endforeach</select></div>
                                <div class="col-md-4"><label>Status</label><select name="status" class="form-control"><option value="pending" {{ $selectedTask->status === 'pending' ? 'selected' : '' }}>Pending</option><option value="in-progress" {{ $selectedTask->status === 'in-progress' ? 'selected' : '' }}>In progress</option><option value="completed" {{ $selectedTask->status === 'completed' ? 'selected' : '' }}>Completed</option></select></div>
                                <div class="col-md-4"><label>% complete</label><input type="number" min="0" max="100" name="completion_percentage" class="form-control" value="{{ $selectedTask->completion_percentage }}"></div>
                                <div class="col-12 d-flex justify-content-end"><button type="submit" class="btn btn-sm btn-outline-primary">Update task details</button></div>
                            </form>

                            <form method="get" action="{{ route('planner.events.show', $event) }}" class="row g-3 mb-4">
                                <input type="hidden" name="task" value="{{ $selectedTask->id }}">
                                <div class="col-md-3"><label>Min quote</label><input type="number" name="min_price" step="0.01" min="0" class="form-control" value="{{ $vendorFilters['min_price'] }}"></div>
                                <div class="col-md-3"><label>Max quote</label><input type="number" name="max_price" step="0.01" min="0" class="form-control" value="{{ $vendorFilters['max_price'] }}"></div>
                                <div class="col-md-3"><label>Min rating</label><input type="number" name="rating" step="0.1" min="0" max="5" class="form-control" value="{{ $vendorFilters['rating'] }}"></div>
                                <div class="col-md-3"><label>Location</label><input type="text" name="location" class="form-control" value="{{ $vendorFilters['location'] }}" placeholder="Lagos"></div>
                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Apply filters</button>
                                </div>
                            </form>

                            @if($selectedTask->event_service_category_id)
                                <div class="vendor-grid mb-4">
                                    @forelse($matchingTaskVendors as $vendor)
                                        <div class="vendor-card {{ $vendor->is_available_for_event_date ? '' : 'vendor-card--unavailable' }}">
                                            <div class="d-flex justify-content-between gap-3 mb-2">
                                                <div class="font-weight-semibold">{{ $vendor->vendor_name }}</div>
                                                <div class="small text-muted">{{ number_format((float) $vendor->rating, 1) }}/5.0</div>
                                            </div>
                                            <div class="small text-muted mb-2">{{ $vendor->short_description ?: 'No catalog summary yet.' }}</div>
                                            <div class="vendor-card__price mb-2">{{ $vendor->price_range_label }}</div>
                                            <div class="small text-muted">{{ $vendor->service_location ?: 'Nigeria' }}{{ $vendor->contact_phone ? ' • ' . $vendor->contact_phone : '' }}</div>
                                            <div class="small {{ $vendor->is_available_for_event_date ? 'text-success' : 'text-danger' }} mt-2">{{ $vendor->availability_message }}</div>
                                            <form method="post" action="{{ route('planner.events.vendors.recommendations.store', [$event, $vendor]) }}" class="mt-3 d-flex gap-2 flex-wrap">
                                                @csrf
                                                <input type="hidden" name="planner_event_task_id" value="{{ $selectedTask->id }}">
                                                <input type="hidden" name="status" value="shortlisted">
                                                <button type="submit" class="btn btn-sm btn-outline-primary" {{ $vendor->is_available_for_event_date ? '' : 'disabled' }}>Shortlist</button>
                                            </form>
                                            <form method="post" action="{{ route('planner.events.vendors.recommendations.store', [$event, $vendor]) }}" class="mt-2">
                                                @csrf
                                                <input type="hidden" name="planner_event_task_id" value="{{ $selectedTask->id }}">
                                                <input type="hidden" name="status" value="booked">
                                                <button type="submit" class="btn btn-sm btn--primary w-100" {{ $vendor->is_available_for_event_date ? '' : 'disabled' }}>Assign to task</button>
                                            </form>
                                        </div>
                                    @empty
                                        <div class="small text-muted">No vendors match this task and filter combination. Raise the budget or relax the filters.</div>
                                    @endforelse
                                </div>
                            @else
                                <div class="small text-muted mb-4">This task is not mapped to a vendor category yet. Use the task update form or create the task with a category.</div>
                            @endif

                            <form method="post" action="{{ route('planner.events.vendors.store', $event) }}" class="row g-3">
                                @csrf
                                <div class="col-md-4"><label>Task</label><select name="planner_event_task_id" class="form-control"><option value="">General event vendor</option>@foreach($event->tasks as $taskOption)<option value="{{ $taskOption->id }}" {{ $selectedTask->id === $taskOption->id ? 'selected' : '' }}>{{ $taskOption->task_name }}</option>@endforeach</select></div>
                                <div class="col-md-4"><label>Service category</label><select name="event_service_category_id" class="form-control"><option value="">Custom category</option>@foreach($serviceCategories as $serviceCategory)<option value="{{ $serviceCategory->id }}" {{ $selectedTask->event_service_category_id === $serviceCategory->id ? 'selected' : '' }}>{{ $serviceCategory->name }}</option>@endforeach</select></div>
                                <div class="col-md-4"><label>Vendor name</label><input type="text" name="vendor_name" class="form-control" required></div>
                                <div class="col-md-4"><label>Category label</label><input type="text" name="service_category" class="form-control" value="{{ $selectedTask->service_category_label }}" placeholder="Catering, decor, venue" required></div>
                                <div class="col-md-4"><label>Vendor email</label><input type="email" name="vendor_email" class="form-control"></div>
                                <div class="col-md-4"><label>Vendor phone</label><input type="text" name="vendor_phone" class="form-control"></div>
                                <div class="col-md-4"><label>Status</label><select name="status" class="form-control"><option value="prospect">Prospect</option><option value="shortlisted">Shortlisted</option><option value="booked">Booked</option><option value="completed">Completed</option></select></div>
                                <div class="col-12"><label>Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                                <div class="col-12"><button type="submit" class="btn btn-sm btn--primary">Assign manual vendor</button></div>
                            </form>

                            <div class="mt-4 p-3 bg-white rounded border">
                                <div class="font-weight-semibold mb-2">Planner and owner discussion</div>
                                @forelse($selectedTask->comments as $comment)
                                    <div class="border rounded p-2 mb-2 bg-light">
                                        <div class="small font-weight-semibold">{{ $comment->author_name }} <span class="text-muted text-capitalize">• {{ $comment->author_type }}</span></div>
                                        <div class="small text-muted">{{ $comment->body ?: 'Attachment or approval only.' }}</div>
                                        @if($comment->approval_action !== 'comment')<div class="small text-info text-capitalize">{{ str_replace('_', ' ', $comment->approval_action) }}</div>@endif
                                        @foreach($comment->attachments as $attachment)
                                            <div class="small"><a href="{{ $attachment->url }}" target="_blank">{{ $attachment->original_name }}</a></div>
                                        @endforeach
                                    </div>
                                @empty
                                    <div class="small text-muted mb-2">No comments yet.</div>
                                @endforelse
                                <form method="post" action="{{ route('planner.events.comments.store', $event) }}" enctype="multipart/form-data" class="row g-2">
                                    @csrf
                                    <input type="hidden" name="commentable_type" value="task">
                                    <input type="hidden" name="commentable_id" value="{{ $selectedTask->id }}">
                                    <div class="col-md-8"><input type="text" name="body" class="form-control" placeholder="Add a planner note for owners"></div>
                                    <div class="col-md-2"><input type="file" name="attachment" class="form-control"></div>
                                    <div class="col-md-2"><button type="submit" class="btn btn-sm btn-outline-secondary w-100">Post</button></div>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-4">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Packages</h3>
                    <form method="post" action="{{ route('planner.events.packages.store', $event) }}">
                        @csrf
                        <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                        <div class="form-group"><label>Price</label><input type="number" step="0.01" min="0" name="price" class="form-control" required></div>
                        <div class="form-group"><label>Capacity</label><input type="number" min="1" name="capacity" class="form-control"></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="draft">Draft</option><option value="active">Active</option><option value="archived">Archived</option></select></div>
                        <button type="submit" class="btn btn--primary">Save package</button>
                    </form>
                    <div class="mt-3">
                        @forelse($event->packages as $package)
                            <div class="border rounded p-2 mb-2">
                                <div class="font-weight-semibold">{{ $package->name }}</div>
                                <div class="small text-muted">{{ $package->price }} • {{ $package->capacity ?: 'No cap' }} guests • {{ $package->status }}</div>
                            </div>
                        @empty
                            <div class="text-muted">No packages yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card planner-card h-100">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Event experience settings</h3>
                    <form method="post" action="{{ route('planner.events.experience-settings.update', $event) }}">
                        @csrf
                        <div class="form-group">
                            <label class="d-block">Shared gallery</label>
                            <label class="mb-0 mr-3"><input type="checkbox" name="shared_gallery_enabled" value="1" {{ $event->shared_gallery_enabled ? 'checked' : '' }}> Enable attendee gallery</label>
                        </div>
                        <div class="form-group">
                            <label class="d-block">Attendee uploads</label>
                            <label class="mb-0"><input type="checkbox" name="allow_attendee_gallery_uploads" value="1" {{ $event->allow_attendee_gallery_uploads ? 'checked' : '' }}> Let registered attendees upload directly</label>
                        </div>
                        <div class="form-group">
                            <label class="d-block">Gift registry</label>
                            <label class="mb-0"><input type="checkbox" name="gift_registry_enabled" value="1" {{ $event->gift_registry_enabled ? 'checked' : '' }}> Accept gift contributions</label>
                        </div>
                        <div class="form-group"><label>Latitude</label><input type="number" step="0.000001" name="latitude" value="{{ old('latitude', $event->latitude) }}" class="form-control"></div>
                        <div class="form-group"><label>Longitude</label><input type="number" step="0.000001" name="longitude" value="{{ old('longitude', $event->longitude) }}" class="form-control"></div>
                        <button type="submit" class="btn btn--primary">Save experience settings</button>
                    </form>

                    <hr>

                    <h4 class="h6 mb-3">Planner gallery upload</h4>
                    <form method="post" action="{{ route('planner.events.gallery.store', $event) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group"><label>Caption</label><input type="text" name="caption" class="form-control" placeholder="Ceremony decor, welcome table, vendor reveal..."></div>
                        <div class="form-group"><label>Image or video</label><input type="file" name="asset" class="form-control" required></div>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Upload to gallery</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Ticketing and attendees</h3>
                    <form method="post" action="{{ route('planner.events.tickets.store', $event) }}" class="mb-4">
                        @csrf
                        <div class="form-group"><label>Ticket name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-group"><label>Package</label><select name="planner_event_package_id" class="form-control"><option value="">Independent ticket</option>@foreach($event->packages as $package)<option value="{{ $package->id }}">{{ $package->name }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Description</label><input type="text" name="description" class="form-control"></div>
                        <div class="form-group"><label>Price</label><input type="number" step="0.01" min="0" name="price" class="form-control" required></div>
                        <div class="form-group"><label>Quantity</label><input type="number" min="0" name="quantity" class="form-control" required></div>
                        <div class="form-group"><label>Sale start</label><input type="datetime-local" name="sale_start" class="form-control"></div>
                        <div class="form-group"><label>Sale end</label><input type="datetime-local" name="sale_end" class="form-control"></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="draft">Draft</option><option value="live">Live</option><option value="sold_out">Sold out</option></select></div>
                        <button type="submit" class="btn btn-sm btn--primary">Add ticket type</button>
                    </form>
                    <form method="post" action="{{ route('planner.events.attendees.store', $event) }}">
                        @csrf
                        <div class="form-group"><label>Attendee name</label><input type="text" name="name" class="form-control" required></div>
                        <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                        <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control"></div>
                        <div class="form-group"><label>Ticket</label><select name="planner_event_ticket_type_id" class="form-control"><option value="">No ticket</option>@foreach($event->ticketTypes as $ticketType)<option value="{{ $ticketType->id }}">{{ $ticketType->name }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="invited">Invited</option><option value="registered">Registered</option><option value="checked_in">Checked in</option><option value="cancelled">Cancelled</option></select></div>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Add attendee</button>
                    </form>
                    <div class="mt-3">
                        @forelse($event->ticketTypes as $ticketType)
                            <div class="border rounded p-2 mb-2">
                                <div class="font-weight-semibold">{{ $ticketType->name }}</div>
                                <div class="small text-muted">{{ $ticketType->price }} • {{ $ticketType->remaining_quantity }} of {{ $ticketType->quantity }} seats left • {{ $ticketType->status }}</div>
                                <div class="small text-muted mt-1">{{ $ticketType->sold }} sold • N{{ number_format((float) $ticketType->price * (int) $ticketType->sold, 0) }} revenue estimate</div>
                                @if($ticketType->sale_start || $ticketType->sale_end)
                                    <div class="small text-muted mt-1">Sales {{ $ticketType->sale_start ? $ticketType->sale_start->format('d M Y h:i A') : 'now' }} to {{ $ticketType->sale_end ? $ticketType->sale_end->format('d M Y h:i A') : 'event start' }}</div>
                                @endif
                            </div>
                        @empty
                            <div class="small text-muted">No ticket types yet.</div>
                        @endforelse
                        <hr>
                        @forelse($event->attendees as $attendee)
                            <div class="small mb-2">
                                {{ $attendee->name ?: 'Pending attendee profile' }}{{ $attendee->ticketType ? ' • ' . $attendee->ticketType->name : '' }} • {{ $attendee->status }}
                                @if($attendee->order_id)
                                    • Order #{{ $attendee->order_id }}
                                @endif
                                @if($attendee->profile_completed)
                                    • completed
                                @else
                                    • awaiting details
                                @endif
                            </div>
                        @empty
                            <div class="small text-muted">No attendees yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card planner-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Vendor assignment</h3>
                    <div class="mb-4">
                        <div class="font-weight-semibold mb-2">Recommended within budget</div>
                        @forelse($recommendedVendors as $category => $vendors)
                            <div class="mb-3">
                                <div class="small text-uppercase text-muted mb-2">{{ $category }}</div>
                                <div class="vendor-grid">
                                    @foreach($vendors as $vendor)
                                        <div class="vendor-card {{ $vendor->is_available_for_event_date ? '' : 'vendor-card--unavailable' }}">
                                            <div class="font-weight-semibold">{{ $vendor->vendor_name }}</div>
                                            <div class="small text-muted mb-2">{{ $vendor->short_description }}</div>
                                            <div class="vendor-card__price mb-2">{{ $vendor->price_range_label }}</div>
                                            <div class="small text-muted">{{ $vendor->service_location ?: 'Nigeria' }}{{ $vendor->contact_phone ? ' • ' . $vendor->contact_phone : '' }} • {{ number_format((float) $vendor->rating, 1) }}/5.0</div>
                                            <div class="small {{ $vendor->is_available_for_event_date ? 'text-success' : 'text-danger' }} mt-2">{{ $vendor->availability_message }}</div>
                                            <form method="post" action="{{ route('planner.events.vendors.recommendations.store', [$event, $vendor]) }}" class="mt-3">
                                                @csrf
                                                <input type="hidden" name="status" value="shortlisted">
                                                <button type="submit" class="btn btn-sm btn-outline-primary" {{ $vendor->is_available_for_event_date ? '' : 'disabled' }}>Shortlist vendor</button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="small text-muted">No vendors fit the current budget yet. Increase the budget slider to expand the shortlist.</div>
                        @endforelse
                    </div>

                    <form method="post" action="{{ route('planner.events.vendors.store', $event) }}">
                        @csrf
                        <div class="form-group"><label>Task</label><select name="planner_event_task_id" class="form-control"><option value="">General event vendor</option>@foreach($event->tasks as $taskOption)<option value="{{ $taskOption->id }}">{{ $taskOption->task_name }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Service category</label><select name="event_service_category_id" class="form-control"><option value="">Select category</option>@foreach($serviceCategories as $serviceCategory)<option value="{{ $serviceCategory->id }}">{{ $serviceCategory->name }}</option>@endforeach</select></div>
                        <div class="form-group"><label>Category label</label><input type="text" name="service_category" class="form-control" placeholder="Catering, decor, venue" required></div>
                        <div class="form-group"><label>Vendor name</label><input type="text" name="vendor_name" class="form-control" required></div>
                        <div class="form-group"><label>Vendor email</label><input type="email" name="vendor_email" class="form-control"></div>
                        <div class="form-group"><label>Vendor phone</label><input type="text" name="vendor_phone" class="form-control"></div>
                        <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="prospect">Prospect</option><option value="shortlisted">Shortlisted</option><option value="booked">Booked</option><option value="completed">Completed</option></select></div>
                        <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                        <button type="submit" class="btn btn-sm btn--primary">Assign vendor</button>
                    </form>
                    <div class="mt-3">
                        @forelse($event->vendorAssignments as $assignment)
                            <div class="border rounded p-2 mb-2">
                                <div class="font-weight-semibold">{{ $assignment->service_category_label }}</div>
                                <div class="small text-muted">{{ $assignment->vendor_name }}{{ $assignment->vendor_email ? ' • ' . $assignment->vendor_email : '' }}{{ $assignment->vendor_phone ? ' • ' . $assignment->vendor_phone : '' }}</div>
                                @if($assignment->serviceVendor)
                                    <div class="small text-muted">{{ $assignment->serviceVendor->price_range_label }}</div>
                                @endif
                                <div class="small text-muted">{{ $assignment->task?->task_name ?: 'General event vendor' }}</div>
                                <div class="small text-muted">{{ $assignment->status }}</div>
                            </div>
                        @empty
                            <div class="text-muted">No vendors assigned yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card planner-card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-3">
                        <div>
                            <h3 class="h5 mb-1">Shared gallery</h3>
                            <div class="text-muted">Planner uploads and attendee contributions appear here once approved.</div>
                        </div>
                        <div class="small text-muted">{{ $sharedUploads }} approved uploads</div>
                    </div>
                    <div class="row g-3">
                        @forelse($event->media as $media)
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="font-weight-semibold text-capitalize mb-1">{{ $media->media_type }}</div>
                                    <div class="small text-muted mb-2">{{ $media->uploaded_by_name ?: 'Planner upload' }}{{ $media->uploaded_by_email ? ' • ' . $media->uploaded_by_email : '' }}</div>
                                    @if($media->media_type === 'image')
                                        <img src="{{ $media->file_url }}" alt="{{ $media->caption ?: $event->title }}" class="img-fluid rounded mb-2">
                                    @else
                                        <video src="{{ $media->file_url }}" controls class="w-100 rounded mb-2" style="max-height: 220px;"></video>
                                    @endif
                                    <div class="small text-muted">{{ $media->caption ?: 'No caption provided.' }}</div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12"><div class="small text-muted">No gallery uploads yet.</div></div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card planner-card h-100">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Gift registry</h3>
                    <form method="post" action="{{ route('planner.events.gifts.store', $event) }}" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <div class="form-group"><label>Gift title</label><input type="text" name="title" class="form-control" required></div>
                        <div class="form-group"><label>Description</label><textarea name="description" rows="3" class="form-control"></textarea></div>
                        <div class="form-group"><label>Target amount</label><input type="number" min="0.01" step="0.01" name="target_amount" class="form-control" required></div>
                        <div class="form-group"><label>Contribution mode</label><select name="contribution_mode" class="form-control"><option value="partial">Partial contributions</option><option value="full">Full purchase only</option><option value="both">Full or partial</option></select></div>
                        <div class="form-group"><label>Reference image</label><input type="file" name="image" class="form-control"></div>
                        <button type="submit" class="btn btn-sm btn-outline-primary">Add registry item</button>
                    </form>

                    @forelse($event->gifts as $gift)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between gap-3 flex-wrap">
                                <div>
                                    <div class="font-weight-semibold">{{ $gift->title }}</div>
                                    <div class="small text-muted">{{ $gift->description ?: 'Registry item for event guests.' }}</div>
                                </div>
                                <div class="text-right small text-muted text-capitalize">{{ $gift->status }} • {{ $gift->contribution_mode }}</div>
                            </div>
                            <div class="small text-muted mt-2">Target N{{ number_format((float) $gift->target_amount, 0) }} • pledged N{{ number_format((float) $gift->pledged_amount, 0) }} • remaining N{{ number_format((float) $gift->remaining_amount, 0) }}</div>
                            <div class="progress mt-2" style="height: 8px; border-radius: 999px;">
                                <div class="progress-bar bg-success" style="width: {{ min(100, $gift->progress_percentage) }}%"></div>
                            </div>
                            <div class="small text-muted mt-2">{{ $gift->contributions->count() }} contributions recorded</div>
                        </div>
                    @empty
                        <div class="small text-muted">No gift registry items yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection