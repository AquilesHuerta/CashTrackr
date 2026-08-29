<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class verifymail extends Notification
{
    use Queueable;
    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            [
                'id' => $notifiable->getKey(),
                'hash' => sha1($notifiable->getEmailForVerification()),
            ]
        );
        return (new MailMessage)
            ->subject('confirma tu cuenta')
            ->greeting('¡hola!')
            ->line('Gracias por registrate en CashTracker, verificate si eres tu ')
            ->action('Confirmar cuenta', $verificationUrl)
            ->line('si no solisitaste esto, ignora este mensaje')
            ->salutation('saludos desgraciado');
    }

}
