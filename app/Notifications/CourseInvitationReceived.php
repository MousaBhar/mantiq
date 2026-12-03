<?php

namespace App\Notifications;

use App\Models\CourseInvitation;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseInvitationReceived extends Notification
{
    public function __construct(private CourseInvitation $invitation)
    {
    }

    /**
     * Registered users get the email and an in-app notification;
     * people without an account get the email only.
     */
    public function via(object $notifiable): array
    {
        return $notifiable instanceof AnonymousNotifiable ? ['mail'] : ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $course = $this->invitation->content->title;

        return (new MailMessage)
            ->subject('دعوة إلى دورة: ' . $course)
            ->greeting('السلام عليكم')
            ->line('تمت دعوتك للانضمام إلى دورة «' . $course . '» على منصة منطق.')
            ->action('قبول الدعوة', route('invitations.show', $this->invitation->token))
            ->line('ينتهي رابط الدعوة في ' . $this->invitation->expires_at->format('Y-m-d') . '.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Course invitation',
            'message' => $this->invitation->content->title,
            'url' => route('invitations.show', $this->invitation->token, false),
        ];
    }
}
