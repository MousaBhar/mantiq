<?php

namespace App\Notifications;

use App\Models\Certificate;
use Illuminate\Notifications\Notification;

class CertificateEarned extends Notification
{
    public function __construct(private Certificate $certificate)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'You earned a certificate',
            'message' => $this->certificate->content->title,
            'url' => route('certificates.show', $this->certificate, false),
        ];
    }
}
