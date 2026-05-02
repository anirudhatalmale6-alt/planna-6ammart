@extends('layouts.event-owner.app')

@section('title', $owner->event->title)

@push('css_or_js')
    <style>
        .budget-slider-card { background: linear-gradient(135deg, rgba(24, 50, 63, 0.08), rgba(119, 191, 163, 0.18)); border-radius: 20px; padding: 20px; }
        .budget-amount { font-size: 28px; font-weight: 700; color: #18323f; }
        .vendor-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
        .vendor-card { border: 1px solid rgba(24, 50, 63, 0.08); border-radius: 16px; padding: 16px; background: #fff; }
        .vendor-card__price { font-weight: 600; color: #18323f; }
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
        });
    </script>
@endpush

@section('content')
    <div class="owner-hero">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <div class="small text-white-50 mb-2">{{ isset($viaInvite) ? 'Invitation access' : 'Owner dashboard' }}</div>
                <h1 class="h3 mb-2">{{ $owner->event->title }}</h1>
                <p class="mb-2 text-white-50">{{ $owner->event->notes ?: 'Your planner will keep this event updated with milestones, tasks, and progress.' }}</p>
                <div class="metric-pill">{{ ucfirst($owner->relationship_label) }}</div>
                <div class="metric-pill">{{ \App\Models\PlannerEventOwner::roleOptions()[$owner->owner_role] ?? ucfirst($owner->owner_role) }}</div>
                <div class="metric-pill">{{ $owner->event->progress_percentage }}% overall progress</div>
                <div class="metric-pill">{{ ucfirst($owner->status) }}</div>
            </div>
            <div class="text-right">
                <div class="small text-white-50">Planner</div>
                <div class="font-weight-semibold">{{ $owner->event->planner->f_name }} {{ $owner->event->planner->l_name }}</div>
                <div class="small text-white-50">{{ $owner->event->planner->email }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card owner-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Event overview</h2>
                    <div class="mb-2"><strong>Date:</strong> {{ $owner->event->event_date ? $owner->event->event_date->format('d M Y') : 'Pending' }}</div>
                    <div class="mb-2"><strong>Location:</strong> {{ $owner->event->location ?: 'Pending' }}</div>
                    <div class="mb-2"><strong>Guests:</strong> {{ $owner->event->guest_capacity ?: 'TBD' }}</div>
                    <div class="mb-2"><strong>Budget:</strong> N{{ number_format((float) $owner->event->budget_amount, 0) }}</div>
                    <div class="mb-2"><strong>Lead client:</strong> {{ $owner->event->client?->name ?: 'Independent event' }}</div>
                    <div class="mb-3"><strong>Owners:</strong> {{ $owner->event->owners->pluck('name')->join(', ') }}</div>
                    <div class="mb-3"><strong>Your permissions:</strong> {{ collect($owner->granted_permissions)->map(fn ($permission) => \App\Models\PlannerEventOwner::permissionOptions()[$permission] ?? $permission)->join(', ') }}</div>
                    <div class="progress mb-2">
                        <div class="progress-bar bg-success" style="width: {{ $owner->event->progress_percentage }}%"></div>
                    </div>
                    <div class="small text-muted">Last planner update {{ $owner->event->updated_at->diffForHumans() }}</div>
                    <hr>
                    <div class="small text-muted mb-2">Ticket tiers: {{ $owner->event->ticketTypes->count() }}</div>
                    <div class="small text-muted mb-2">Attendees tracked: {{ $owner->event->attendees->count() }}</div>
                    <div class="small text-muted">Vendors assigned: {{ $owner->event->vendorAssignments->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card owner-card">
                <div class="card-body p-4">
                    <div class="budget-slider-card mb-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div>
                                <h2 class="h5 mb-2">Budget and vendor matches</h2>
                                <div class="text-muted mb-2">Adjust the budget slider to widen or narrow the vendor options shared for this event.</div>
                                <div class="budget-amount" id="owner-budget-display">N{{ number_format((float) $owner->event->budget_amount, 0) }}</div>
                            </div>
                            <div class="small text-muted text-right">Matches available: {{ collect($recommendedVendors)->flatten(1)->count() }}</div>
                        </div>
                        <form method="post" action="{{ route('event-owner.budget.update') }}" class="mt-3">
                            @csrf
                            @if(isset($viaInvite))
                                <input type="hidden" name="access_token" value="{{ $owner->access_token }}">
                            @else
                                <input type="hidden" name="owner_id" value="{{ $owner->id }}">
                            @endif
                            <input type="range" name="budget_amount" class="custom-range" min="{{ $budgetSlider['min'] }}" max="{{ $budgetSlider['max'] }}" step="{{ $budgetSlider['step'] }}" value="{{ (int) $owner->event->budget_amount }}" data-budget-slider data-target="#owner-budget-display">
                            <div class="d-flex justify-content-between small text-muted"><span>N{{ number_format($budgetSlider['min'], 0) }}</span><span>N{{ number_format($budgetSlider['max'], 0) }}</span></div>
                            <button type="submit" class="btn btn-sm btn-outline-primary mt-3">Update budget</button>
                        </form>
                    </div>

                    <h2 class="h5 mb-3">Milestones and task progress</h2>
                    @forelse($owner->event->milestones as $milestone)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <div>
                                    <div class="font-weight-semibold">{{ $milestone->title }}</div>
                                    <div class="small text-muted">{{ $milestone->description ?: 'Planner milestone update.' }}</div>
                                    <div class="small text-muted">Due {{ $milestone->due_date ? $milestone->due_date->format('d M Y') : 'TBD' }} • Updated {{ $milestone->updated_at->diffForHumans() }}</div>
                                    <div class="small text-muted">Approval: {{ str_replace('_', ' ', $milestone->approval_status) }}{{ $milestone->approver ? ' by ' . $milestone->approver->name : '' }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="badge badge-soft-info text-capitalize mb-2">{{ $milestone->status }}</div>
                                    <div class="small text-muted">{{ $milestone->progress_percentage }}%</div>
                                </div>
                            </div>
                            <div class="progress mb-3">
                                <div class="progress-bar bg-info" style="width: {{ $milestone->progress_percentage }}%"></div>
                            </div>
                            <div class="bg-light rounded p-3 mb-3">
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
                                @if($owner->allows('comment') || $owner->allows('approve') || $owner->allows('upload'))
                                    <form method="post" action="{{ route('event-owner.feedback') }}" enctype="multipart/form-data" class="row g-2">
                                        @csrf
                                        @if(isset($viaInvite))
                                            <input type="hidden" name="access_token" value="{{ $owner->access_token }}">
                                        @else
                                            <input type="hidden" name="owner_id" value="{{ $owner->id }}">
                                        @endif
                                        <input type="hidden" name="commentable_type" value="milestone">
                                        <input type="hidden" name="commentable_id" value="{{ $milestone->id }}">
                                        <div class="col-md-7"><input type="text" name="body" class="form-control" placeholder="Add your response"></div>
                                        <div class="col-md-3"><select name="approval_action" class="form-control"><option value="comment">Comment only</option>@if($owner->allows('approve'))<option value="approved">Approve</option><option value="changes_requested">Request changes</option>@endif</select></div>
                                        <div class="col-md-2"><input type="file" name="attachment" class="form-control"></div>
                                        <div class="col-12"><button type="submit" class="btn btn-sm btn-outline-primary">Send milestone response</button></div>
                                    </form>
                                @endif
                            </div>
                            @forelse($milestone->tasks as $task)
                                <div class="border-top pt-3 mt-3">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div>
                                            <div class="font-weight-semibold">{{ $task->title }}</div>
                                            <div class="small text-muted">{{ $task->description ?: 'Task update from your planner.' }}</div>
                                            <div class="small text-muted">Due {{ $task->due_date ? $task->due_date->format('d M Y') : 'TBD' }} • Updated {{ $task->updated_at->diffForHumans() }}</div>
                                            <div class="small text-muted">Approval: {{ str_replace('_', ' ', $task->approval_status) }}{{ $task->approver ? ' by ' . $task->approver->name : '' }}</div>
                                        </div>
                                        <div class="text-right">
                                            <div class="badge badge-soft-secondary text-capitalize mb-2">{{ $task->status }}</div>
                                            <div class="small text-muted">{{ $task->completion_percentage }}%</div>
                                        </div>
                                    </div>
                                    <div class="progress mt-2">
                                        <div class="progress-bar bg-warning" style="width: {{ $task->completion_percentage }}%"></div>
                                    </div>
                                    <div class="bg-light rounded p-3 mt-3">
                                        <div class="font-weight-semibold mb-2">Task discussion</div>
                                        @forelse($task->comments as $comment)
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
                                        @if($owner->allows('comment') || $owner->allows('approve') || $owner->allows('upload'))
                                            <form method="post" action="{{ route('event-owner.feedback') }}" enctype="multipart/form-data" class="row g-2">
                                                @csrf
                                                @if(isset($viaInvite))
                                                    <input type="hidden" name="access_token" value="{{ $owner->access_token }}">
                                                @else
                                                    <input type="hidden" name="owner_id" value="{{ $owner->id }}">
                                                @endif
                                                <input type="hidden" name="commentable_type" value="task">
                                                <input type="hidden" name="commentable_id" value="{{ $task->id }}">
                                                <div class="col-md-7"><input type="text" name="body" class="form-control" placeholder="Add your response"></div>
                                                <div class="col-md-3"><select name="approval_action" class="form-control"><option value="comment">Comment only</option>@if($owner->allows('approve'))<option value="approved">Approve</option><option value="changes_requested">Request changes</option>@endif</select></div>
                                                <div class="col-md-2"><input type="file" name="attachment" class="form-control"></div>
                                                <div class="col-12"><button type="submit" class="btn btn-sm btn-outline-primary">Send task response</button></div>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="small text-muted">No tasks posted under this milestone yet.</div>
                            @endforelse
                        </div>
                    @empty
                        <div class="text-muted">Your planner has not posted milestones yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-1">
        <div class="col-lg-6">
            <div class="card owner-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Packages and ticketing</h2>
                    @forelse($owner->event->packages as $package)
                        <div class="border rounded p-3 mb-3">
                            <div class="font-weight-semibold">{{ $package->name }}</div>
                            <div class="small text-muted">{{ $package->description ?: 'Planner package' }}</div>
                            <div class="small text-muted">{{ $package->price }} • {{ $package->capacity ?: 'No cap' }} guests • {{ $package->status }}</div>
                        </div>
                    @empty
                        <div class="small text-muted">No packages shared yet.</div>
                    @endforelse
                    <hr>
                    @forelse($owner->event->ticketTypes as $ticketType)
                        <div class="small mb-2">{{ $ticketType->name }} • {{ $ticketType->price }} • {{ $ticketType->quantity }} seats • {{ $ticketType->status }}</div>
                    @empty
                        <div class="small text-muted">No ticket types published yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card owner-card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Attendees and vendors</h2>
                    <div class="font-weight-semibold mb-2">Attendees</div>
                    @forelse($owner->event->attendees as $attendee)
                        <div class="small mb-2">{{ $attendee->name }}{{ $attendee->ticketType ? ' • ' . $attendee->ticketType->name : '' }} • {{ $attendee->status }}</div>
                    @empty
                        <div class="small text-muted mb-3">No attendees recorded yet.</div>
                    @endforelse
                    <div class="font-weight-semibold mb-2 mt-3">Vendor assignments</div>
                    @forelse($owner->event->vendorAssignments as $assignment)
                        <div class="border rounded p-2 mb-2">
                            <div class="small font-weight-semibold">{{ $assignment->service_category }}</div>
                            <div class="small text-muted">{{ $assignment->vendor_name }} • {{ $assignment->status }}</div>
                            @if($assignment->serviceVendor)
                                <div class="small text-muted">{{ $assignment->serviceVendor->price_range_label }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="small text-muted">No vendor assignments shared yet.</div>
                    @endforelse

                    <div class="font-weight-semibold mb-2 mt-4">Recommended within budget</div>
                    @forelse($recommendedVendors as $category => $vendors)
                        <div class="mb-3">
                            <div class="small text-uppercase text-muted mb-2">{{ $category }}</div>
                            <div class="vendor-grid">
                                @foreach($vendors as $vendor)
                                    <div class="vendor-card">
                                        <div class="font-weight-semibold">{{ $vendor->vendor_name }}</div>
                                        <div class="small text-muted mb-2">{{ $vendor->short_description }}</div>
                                        <div class="vendor-card__price mb-2">{{ $vendor->price_range_label }}</div>
                                        <div class="small text-muted">{{ $vendor->service_location ?: 'Nigeria' }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @empty
                        <div class="small text-muted">No vendors fit the current budget yet. Increase the budget slider to reveal more options.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection