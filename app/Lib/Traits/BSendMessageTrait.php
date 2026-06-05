<?php

namespace App\Lib\Traits;

use App\Models\Pack;
use App\Models\User;
use App\Notifications\AdminMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/**
 * Trait BSendMessageTrait
 * @package App\Lib\Traits
 */
trait BSendMessageTrait
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function bSendMessage(Request $request): JsonResponse
    {
        ini_set('memory_limit', '2048M');

        $data = $request->only('channel', 'mod', 'text', 'ids', 'filters', 'subject');

        switch ($data['mod']) {
            case 'selected':
                $users = $this->getUsersBySelected($data['ids']);
                break;
            case 'filter':
                $users = $this->getUsersByFilter($data['filters']);
                break;
            default:
                return response()->json([], 500);
        }

        foreach ($users as $i => $user) {
            $user->channel = $data['channel'];
        }


        // Send emails in queue
        switch ($data['channel']) {
            case 'mail':
                Notification::send($users, new AdminMessage($data['text']));

                break;
            case 'sms':
                $pack = new Pack($users, 'sms');
                Notification::send($pack, new AdminMessage($data['text']));

                break;
            case 'message':
                $pack = new Pack($users, 'message');
                Notification::send($pack, new AdminMessage($data['text']));

                break;
        }

        return response()->json([], 200);
    }


}
