<?php

namespace App\Modules\Identity\Notifications;

use App\Modules\Identity\Actions\InviteStaff;
use App\Modules\Identity\Enums\Role;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use SensitiveParameter;

class StaffInvitation extends Notification
{
    public function __construct(
        private string $workspaceName,
        private Role $role,
        private string $inviterName,
        #[SensitiveParameter] public readonly string $token,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Join {$this->workspaceName} on CampusStay")
            ->line("{$this->inviterName} has invited you to join {$this->workspaceName} as: {$this->role->label()}.")
            ->action('View invitation', route('invitations.show', $this->token))
            ->line('The invitation expires in '.InviteStaff::DAYS_VALID.' days. Sign in or register with this email address to accept it.')
            ->line('If you were not expecting this, you can ignore it.');
    }
}
