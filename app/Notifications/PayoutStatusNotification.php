<?php

namespace App\Notifications;

use App\Models\PayoutRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PayoutStatusNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly PayoutRequest $payout) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $status = $this->payout->status->value;

        return (new MailMessage)
            ->subject("Status Payout {$this->payout->payout_number}: {$status}")
            ->line("Pengajuan payout {$this->payout->payout_number} sebesar Rp ".number_format($this->payout->amount, 0, ',', '.')." kini berstatus: {$status}.")
            ->when(
                $this->payout->transfer_reference !== null,
                fn (MailMessage $mail) => $mail->line("Referensi transfer: {$this->payout->transfer_reference}"),
            )
            ->action('Lihat Riwayat Payout', url('/mentor-dashboard/payout'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'payout_id' => $this->payout->id,
            'payout_number' => $this->payout->payout_number,
            'amount' => $this->payout->amount,
            'status' => $this->payout->status->value,
            'transfer_reference' => $this->payout->transfer_reference,
        ];
    }
}
