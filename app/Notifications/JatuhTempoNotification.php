<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class JatuhTempoNotification extends Notification
{
    use Queueable;

    public $transaksi;

    public function __construct($transaksi)
    {
        $this->transaksi = $transaksi;
    }

    public function via($notifiable)
    {
        return ['mail', 'database']; // Kirim ke email & database notifikasi
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Pengingat Pembayaran Kos')
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line('Pembayaran kos untuk bulan ' . \Carbon\Carbon::parse($this->transaksi->tanggal)->translatedFormat('F Y') . ' akan jatuh tempo dalam beberapa hari.')
            ->line('Silakan segera melakukan pembayaran.')
            ->action('Bayar Sekarang', url('/penghuni-kos/pembayaran'))
            ->line('Terima kasih telah tinggal di kos kami.');
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Pembayaran kos untuk bulan ' . \Carbon\Carbon::parse($this->transaksi->tanggal)->translatedFormat('F Y') . ' hampir jatuh tempo.',
            'url' => url('/penghuni-kos/pembayaran')
        ];
    }
}

