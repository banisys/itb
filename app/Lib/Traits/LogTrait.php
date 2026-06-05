<?php

namespace App\Lib\Traits;

use App\Models\CustomLog;
use Illuminate\Support\Facades\Auth;

trait LogTrait
{
    /**
     * @param $object
     * @param $columns
     * @param $type
     * @param string $action
     * @return void
     */
    public static function createLog($object, $columns, $type,string $action = 'updated'): void
    {
        $created = true;
        $user = Auth::user();
        $data = [
            'user_id' => $user?->id,
            'loggable_id' => $object->id,
            'loggable_type' => $type,
            'event' => $action,
        ];
        if ($action == 'updated'){
            $newData = [];
            $oldData = [];
            foreach ($columns as $column){
                if ($object->isDirty($column)){
                    $oldData[$column] = $object->getOriginal($column);
                    $newData[$column] = $object->$column;
                }
            }
            // check create log flag
            if (count($oldData)){
                $data['old_data'] = json_encode($oldData);
                $data['new_data'] = json_encode($newData);
            }else{
                $created = false;
            }
        }
        if ($created){
            CustomLog::create($data);
        }
    }
}
