<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ListingModerationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public readonly string $listingType,
        public readonly string $title,
        public readonly string $decision,
        public readonly ?string $reason = null,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $statusLabel = $this->decision === 'approved' ? 'Disetujui & Diterbitkan' : 'Ditolak';

        $mail = (new MailMessage)
            ->subject("{$this->listingType} {$statusLabel}: {$this->title}")
            ->line("{$this->listingType} \"{$this->title}\" telah {$statusLabel} oleh tim moderator.");

        if ($this->reason !== null && $this->reason !== '') {
            $mail->line("Catatan peninjauan: {$this->reason}");
        }

        return $mail->action('Buka Dashboard Mentor', url('/mentor-dashboard'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'listing_type' => $this->listingType,
            'title' => $this->title,
            'decision' => $this->decision,
            'reason' => $this->reason,
        ];
    }
}
