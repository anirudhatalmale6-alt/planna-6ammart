<?php

namespace App\Services;

use App\CentralLogics\SMS_module;
use App\Mail\PlannerEventOwnerInviteMail;
use App\Models\PlannerEventOwner;
use Illuminate\Support\Facades\Mail;

class PlannerEventInviteDeliveryService
{
    public function send(PlannerEventOwner $owner, array $channels = []): array
    {
        $channels = array_values(array_unique(array_filter($channels)));
        if (empty($channels)) {
            $channels = ['email'];
        }

        $inviteLink = route('event-owner.access', $owner->access_token);
        $delivery = [
            'email' => 'skipped',
            'whatsapp' => 'skipped',
        ];

        if (in_array('email', $channels, true) && $owner->email) {
            try {
                Mail::to($owner->email)->send(new PlannerEventOwnerInviteMail($owner->loadMissing('event.planner'), $inviteLink));
                $owner->forceFill(['email_sent_at' => now()])->save();
                $delivery['email'] = 'sent';
            } catch (\Throwable $exception) {
                $delivery['email'] = 'failed';
            }
        }

        if (in_array('whatsapp', $channels, true) && $owner->phone) {
            $message = sprintf(
                'Hello %s, you have been invited by %s to follow the event "%s". Open your owner portal: %s',
                $owner->name,
                trim($owner->event->planner->f_name . ' ' . $owner->event->planner->l_name),
                $owner->event->title,
                $inviteLink
            );

            $result = SMS_module::send_custom_message($owner->phone, $message);
            if ($result === 'success') {
                $owner->forceFill(['whatsapp_sent_at' => now()])->save();
                $delivery['whatsapp'] = 'sent';
            } elseif ($result === 'not_found') {
                $delivery['whatsapp'] = 'not_configured';
            } else {
                $delivery['whatsapp'] = 'failed';
            }
        }

        $owner->forceFill([
            'delivery_channels' => $channels,
        ])->save();

        return $delivery;
    }
}