<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentConfirmedNotification extends Notification
{
    use Queueable;

    public function __construct(public readonly Order $order) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Pembayaran Dikonfirmasi — {$this->order->order_number}")
            ->line("Pembayaran untuk pesanan {$this->order->order_number} sebesar Rp ".number_format($this->order->total, 0, ',', '.').' telah kami konfirmasi.')
            ->line('Akses kelas atau unduhan produk digital Anda kini telah aktif.')
            ->action('Buka Dashboard Belajar', url('/dashboard'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
            'total' => $this->order->total,
            'message' => "Pembayaran pesanan {$this->order->order_number} berhasil dikonfirmasi.",
        ];
    }
}
