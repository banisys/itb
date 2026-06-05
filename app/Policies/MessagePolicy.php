<?php

namespace App\Policies;

use App\Lib\Traits\PolicyCreateTrait;
use App\Lib\Traits\PolicyDeleteTrait;
use App\Lib\Traits\PolicyListTrait;
use App\Lib\Traits\PolicyStatusTrait;
use App\Lib\Traits\PolicyUpdateTrait;
use App\Lib\Traits\PolicyViewTrait;
use App\Models\Message;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MessagePolicy
{

    use HandlesAuthorization;
    use PolicyListTrait;
    use PolicyStatusTrait;
    use PolicyViewTrait;
    use PolicyCreateTrait;
    use PolicyUpdateTrait;
    use PolicyDeleteTrait;

    protected string $model_name = 'Message';

    /**
     * @param User $user
     * @param Message $message
     * @return bool
     */
    public function own(User $user, Message $message): bool
    {
        $userIds = [$user->id];

        if ($user->group === 'admin') {
            $userIds[] = 3; // userId and fake admin
        }
        return in_array($message->user_sender_id, $userIds) || in_array($message->user_receiver_id, $userIds);
    }

}
