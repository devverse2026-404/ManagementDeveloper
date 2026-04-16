<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class EmailVerificationCode extends Notification
{
    use Queueable;

    protected string $verificationUrl;

    public function __construct(string $verificationUrl)
    {
        $this->verificationUrl = $verificationUrl;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Verifikasi Email untuk Akun Anda')
            ->greeting('Halo ' . $notifiable->name . ',')
            ->line('Anda telah didaftarkan di aplikasi. Klik tombol di bawah untuk memverifikasi email dan mengaktifkan akun Anda.')
            ->action('Verifikasi Email', $this->verificationUrl)
            ->line('Tidak diperlukan kode verifikasi — cukup klik tombol di atas.')
            ->line('Jika tombol di atas tidak berfungsi, buka URL berikut di browser Anda:')
            ->line($this->verificationUrl)
            ->line('Tautan ini berlaku selama 2 jam.')
            ->line('Jika Anda tidak melakukan pendaftaran, abaikan email ini.')
            ->salutation('Salam, Tim Management Dashboard');
    }
}
