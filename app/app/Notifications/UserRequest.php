<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Notifications\UserRequest as modelRequest;

class UserRequest extends Notification
{
    use Queueable;

    protected $userRequest;

    public function __construct($userRequest)
    {
        $this->userRequest = $userRequest;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $subject = '$CАЙТ$zelgavan.by$форма$[Оставить заявку]${' . array_get($this->userRequest, 'phone') .'}';

        return (new MailMessage)
            ->subject($subject)
            ->view('index.mail.user-request', [
                'phone' => array_get($this->userRequest, 'phone'),
                'name' => array_get($this->userRequest, 'name'),
                'email' => array_get($this->userRequest, 'email'),
            ]);
    }

}
