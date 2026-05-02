<?php

namespace App\Mail;

use App\Models\PlannerEventOwner;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PlannerEventOwnerInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PlannerEventOwner $owner, public string $inviteLink)
    {
    }

    public function build(): self
    {
        return $this->subject('You have been invited to collaborate on ' . $this->owner->event->title)
            ->view('emails.planner-event-owner-invite');
    }
}