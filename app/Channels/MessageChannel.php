<?php

namespace App\Channels;

use App\Models\Message;
use Illuminate\Notifications\Notification;

/**
 * Class MessageChannel
 * @package App\Channels
 */
class MessageChannel
{

    /**
     * @param $notifiable
     * @param Notification $notification
     */
    public function send($notifiable, Notification $notification): void
    {
        $message = $notification->toMessage($notifiable);

        // Send notification to the $notifiable instance...
        foreach ($notifiable->chunks as $i => $chunk) {
            foreach ($chunk as $j => $user) {
                Message::create([
                    'user_sender_id' => 3, // fake admin with user id: 3
                    'user_receiver_id' => $user->id,
                    'subject' => 'پیغام از طرف مدیر سایت',
                    'text' => $message['text'],
                    'ip' => '',
                    'sender_status' => 'r',
                    'receiver_status' => 'u',
                    'sender_group' => 'admin',
                    'receiver_group' => $user->group,
                    'can_reply' => 0,
                ]);
            }
        }
    }

}