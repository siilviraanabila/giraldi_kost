<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PaymentReminderNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database']; // Kirim ke email & simpan di database
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Pengingat Pembayaran Kos')
                    ->greeting('Halo ' . $notifiable->name . ',')
                    ->line('Kami ingin mengingatkan bahwa jatuh tempo pembayaran kos Anda tinggal 3 hari lagi.')
                    ->line('Silakan lakukan pembayaran segera untuk menghindari denda.')
                    ->action('Bayar Sekarang', url('/penghuni-kos/pembayaran'))
                    ->line('Terima kasih telah menjadi bagian dari MyKos!');
    }

    /**
     * Simpan notifikasi ke database.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Jatuh tempo pembayaran kos Anda dalam 3 hari. Segera lakukan pembayaran!',
            'url' => url('/penghuni-kos/pembayaran'),
        ];
    }
}

