<?php

namespace App\Channels;

use App\Helpers\Helper;
use Illuminate\Notifications\Notification;

/**
 * Class SMSChannel
 * @package App\Channels
 */
class SMSChannel
{

    /**
     * @param $notifiable
     * @param Notification $notification
     */
    public function send($notifiable, Notification $notification): void
    {
        $message = $notification->toSMS($notifiable);

        // Send notification to the $notifiable instance...
        foreach ($notifiable->chunks as $i => $chunk) {
            $receptor = [];

            foreach ($chunk as $j => $user) {
                if ($user->mobile) {
                    $receptor[] = $user->mobile;
                }
            }

            Helper::sendSms($receptor, $message['text']);
        }
    }

}
