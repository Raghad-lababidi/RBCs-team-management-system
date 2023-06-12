<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Hash;
use Illuminate\Support\Facades\Crypt;

class AddUserNotification extends Notification
{
    use Queueable;
    public $message;
    public $subject;
    public $mailer;
    public $password;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($password)
    {
        $this->message= 'أهلاً بك في فريق RBCs لقد تم قبولك في الفريق';
        $this->subject= 'رسالة قبول';
        $this->mailer= 'smtp';
        $this->password=$password;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
        ->mailer('smtp')
        ->subject($this->subject)
        ->line($this->message)
        ->line('يمكنك تحميل التطبيق الخاص بالمتطوعين من الرابط التالي :')
        ->line('your email : '.$notifiable->email)
        ->line('your password : ' . $this->password);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
