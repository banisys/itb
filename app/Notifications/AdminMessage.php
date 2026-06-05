<?php

namespace App\Notifications;

use App\Channels\SMSChannel;
use App\Channels\MessageChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class AdminMessage extends Notification implements ShouldQueue
{
    use Queueable;

    protected $text = '';
    protected $subject = '';
    //protected $admin_id;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($text, $subject = '')
    {
        $this->text = $text;
        $this->subject = $subject;
        //$this->admin_id = Auth::user()->id;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        switch ($notifiable->channel) {
            case 'sms':
                return [SMSChannel::class];
                break;
            case 'message':
                return [MessageChannel::class];
                break;
            default:
                return [$notifiable->channel];
        }
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param mixed $notifiable
     * @return MailMessage
     */
    public function toMail($notifiable)
    {

        return (new MailMessage)
            //->line('سلام! شما یک پیغام از سایت آی تی بازار دارید. متن پیغام به شرح زیر است:')
            //->line($this->text);
            ->subject(($this->subject ? $this->subject  : __('Admin Message')))
            ->line($this->text);

        //->line('با احترام،')
        //->line('ITBazar');
    }

    /**
     * Get the array representation of the notification.
     *
     * @param mixed $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [

        ];
    }

    public function toMessage($notifiable)
    {
        return [
            //'admin_id' =>  $this->admin_id,
            'text' => $this->text,
        ];
    }

    public function toSMS($notifiable)
    {
        return [
            //'admin_id' =>  $this->admin_id,
            'text' => $this->text,
        ];
    }

}
