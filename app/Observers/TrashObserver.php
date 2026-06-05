<?php

namespace App\Observers;

use App\Models\Trash;
use Illuminate\Support\Facades\Auth;

class TrashObserver
{

	public function deleting($model): void
    {
        $user = Auth::user();

        Trash::create([
            'user_id'      => $user->id,
            'object'       => json_encode($model),
            'trashable_type' => $model->getTable(),
        ]);
	}

}