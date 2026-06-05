<?php

namespace App\Models;

use \App\Observers\UserActionsObserver;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Auth;

trait UserActionsObserverableTrait
{

    /**
     * boot
     */
    public static function boot()
    {
        parent::boot();

        if (Auth::check()) {
            $user = Auth::user();
            if ($user->group === 'admin') {
                self::observe(UserActionsObserver::class);
            }
        }
    }

    /**
     * @return MorphMany
     */
    public function userActions(): MorphMany
    {
        return $this->morphMany(UserAction::class, 'actionable');
    }

}
