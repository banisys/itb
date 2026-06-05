<?php

namespace App\Observers;

use App\Models\UserAction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class UserActionsObserver
{
    /**
     * @param $model
     * @return void
     */
    public function saved($model): void
    {
        $action = explode('@', Route::currentRouteAction())[1];

        // Not run on changing status, active
        if (in_array($action, ['publish', 'bPublish', 'bUnpublish', 'active',
            'bActive', 'bBlock']))
            return;

        $user = Auth::user();

        if ($model->wasRecentlyCreated) {
            $action = 'created';
        } else {
            $action = 'updated';
        }

        UserAction::create([
            'user_id'      => $user->id,
            'action'       => $action,
            'actionable_type' => strtolower(explode('\\', get_class($model))[1]),
            'actionable_id'    => $model->id
        ]);
	}

    /**
     * @param $model
     * @return void
     */
    public function deleting($model): void
    {
	    echo 'id:';
	    echo ($model->id);
	    echo "\n";

	    $user = Auth::user();


	    UserAction::create([
            'user_id'      => $user->id,
            'action'       => 'deleted',
            'actionable_type' => strtolower(explode('\\', get_class($model))[1]),
            'actionable_id'    => $model->id
        ]);

	}

}