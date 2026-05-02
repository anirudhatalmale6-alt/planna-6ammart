<p>Hello {{ $owner->name }},</p>

<p>{{ trim($owner->event->planner->f_name . ' ' . $owner->event->planner->l_name) }} invited you as a {{ $owner->owner_role }} for the event <strong>{{ $owner->event->title }}</strong>.</p>

<p>You can open your event owner portal here:</p>

<p><a href="{{ $inviteLink }}">{{ $inviteLink }}</a></p>

<p>Inside the portal you can review milestones, task progress, approvals, comments, and attachments shared by the planner.</p>